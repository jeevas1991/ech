"""Convert the legacy Google-Sheets workbook into JSON seed data.

Source : ../IP Details_new.xlsx  (Master Sheet, Bed tabs)
Output : database/seeders/data/hospital.json

Clean-up applied while importing (documented in the report):
  * rooms that do not exist in the Bed tab are kept, but the patient is left
    unassigned (bed_id = null) and the original text is preserved in remarks;
  * duplicate active IP numbers are resolved by keeping the newest active row
    and skipping the rest (reported in `skipped`);
  * payment-mode spellings are normalised to the six canonical codes;
  * admission date + time are merged into a single DATETIME.

Usage: python tools/import_xlsx.py
"""

from __future__ import annotations

import datetime as dt
import json
import re
import sys
from collections import Counter
from pathlib import Path

import openpyxl

BASE = Path(__file__).resolve().parent.parent
SOURCE = BASE.parent / "IP Details_new.xlsx"
OUT = BASE / "database" / "seeders" / "data" / "hospital.json"

PAYMENT_MAP = {
    "CASH": "CASH",
    "INS": "INS",
    "CM": "CM",
    "PMJ": "PMJ",
    "ESI": "ESI",
    "ECHS": "ECHS",
    "PM JAY": "PMJ",
    "PMJAY SCHEME": "PMJ",
    "CM SCHEME": "CM",
    "MEDIASSIST": "INS",
    "VIDAL HEALTH TPA": "INS",
    "MD INDIA": "INS",
}

PAYMENT_MODES = [
    ("CASH", "Cash"),
    ("INS", "Insurance"),
    ("CM", "Chief Minister scheme"),
    ("PMJ", "PMJAY scheme"),
    ("ESI", "ESI"),
    ("ECHS", "ECHS"),
]

STATUS_MAP = {
    "in admission": "in_admission",
    "discharge initiated": "discharge_initiated",
    "discharged": "discharged",
}


def clean(value) -> str:
    if value is None:
        return ""
    text = str(value).replace("\u00a0", " ")
    return re.sub(r"\s+", " ", text).strip()


def parse_time(value) -> dt.time:
    """The Time column holds three different shapes of data."""
    if isinstance(value, dt.time):
        return value
    if isinstance(value, dt.datetime):
        return value.time()
    if isinstance(value, float) and 0 <= value <= 24:
        hours = int(value)
        minutes = int(round((value - hours) * 60))
        if minutes == 60:
            hours, minutes = hours + 1, 0
        return dt.time(min(hours, 23), min(minutes, 59))
    text = clean(value)
    match = re.match(r"^(\d{1,2})[.:](\d{2})\s*(AM|PM)?$", text, re.IGNORECASE)
    if match:
        hour, minute = int(match.group(1)), int(match.group(2))
        suffix = (match.group(3) or "").upper()
        if suffix == "PM" and hour < 12:
            hour += 12
        if suffix == "AM" and hour == 12:
            hour = 0
        return dt.time(hour % 24, minute)
    return dt.time(0, 0)


def parse_date(value) -> dt.date | None:
    if isinstance(value, dt.datetime):
        return value.date()
    if isinstance(value, dt.date):
        return value
    text = clean(value)
    for pattern, order in ((r"^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$", "dmy"), (r"^(\d{4})-(\d{1,2})-(\d{1,2})$", "ymd")):
        match = re.match(pattern, text)
        if not match:
            continue
        parts = [int(p) for p in match.groups()]
        day, month, year = (parts[0], parts[1], parts[2]) if order == "dmy" else (parts[2], parts[1], parts[0])
        try:
            return dt.date(year, month, day)
        except ValueError:
            return None
    return None


def iso(value: dt.datetime | None) -> str | None:
    return value.strftime("%Y-%m-%d %H:%M:%S") if value else None


def main() -> int:
    if not SOURCE.is_file():
        print(f"missing source workbook: {SOURCE}", file=sys.stderr)
        return 1

    wb = openpyxl.load_workbook(SOURCE, data_only=True)
    bed_sheet = wb["Bed"]
    master = wb["Master Sheet"]

    # ---- wards and beds -------------------------------------------------
    wards: list[dict] = []
    seen_wards: dict[str, dict] = {}
    beds: list[dict] = []
    seen_beds: set[str] = set()

    for order, (room, category) in enumerate(bed_sheet.iter_rows(min_row=1, max_col=2, values_only=True)):
        room_code = clean(room)
        ward_code = clean(category) or "Uncategorised"
        if not room_code:
            continue
        if ward_code not in seen_wards:
            seen_wards[ward_code] = {
                "code": ward_code,
                "name": ward_code,
                "sort_order": len(wards),
            }
            wards.append(seen_wards[ward_code])
        if room_code in seen_beds:
            continue
        seen_beds.add(room_code)
        beds.append({"ward_code": ward_code, "code": room_code, "sort_order": order})

    # ---- admissions -----------------------------------------------------
    rows: list[dict] = []
    for row_number, row in enumerate(master.iter_rows(min_row=2, max_col=26, values_only=True), start=2):
        if not any(value not in (None, "") for value in row):
            continue

        status_text = clean(row[23]).lower()
        status = STATUS_MAP.get(status_text)
        if status is None:
            continue

        admitted_date = parse_date(row[1])
        if admitted_date is None:
            continue

        room_text = clean(row[11])
        bed_code = room_text if room_text in seen_beds else None

        payment_text = clean(row[10]).upper()
        payment_code = PAYMENT_MAP.get(payment_text)

        rows.append(
            {
                "source_row": row_number,
                "imported_at": iso(row[0]) if isinstance(row[0], dt.datetime) else None,
                "admitted_at": iso(dt.datetime.combine(admitted_date, parse_time(row[2]))),
                "ip_no": clean(row[3]),
                "patient_name": clean(row[4]),
                "gender": {"male": "male", "female": "female"}.get(clean(row[5]).lower(), "other"),
                "age": int(float(row[6])) if row[6] not in (None, "") else 0,
                "consultant": clean(row[7]) or None,
                "diagnosis": clean(row[8]) or None,
                "referral1": clean(row[9]) or None,
                "referral2": clean(row[25]) or None,
                "payment_code": payment_code,
                "payment_raw": clean(row[10]) or None,
                "bed_code": bed_code,
                "room_raw": room_text or None,
                "status": status,
                "initiated_at": iso(row[16]) if isinstance(row[16], dt.datetime) else None,
                "summary_committed_at": iso(row[17]) if isinstance(row[17], dt.datetime) else None,
                "summary_completed_at": iso(row[18]) if isinstance(row[18], dt.datetime) else None,
                "accounts_cleared_at": iso(row[19]) if isinstance(row[19], dt.datetime) else None,
                "pharmacy_cleared_at": iso(row[20]) if isinstance(row[20], dt.datetime) else None,
                "discharged_at": iso(row[21]) if isinstance(row[21], dt.datetime) else None,
            }
        )

    # ---- resolve duplicate live IP numbers ------------------------------
    active = [r for r in rows if r["status"] != "discharged"]
    newest: dict[str, dict] = {}
    for record in active:
        current = newest.get(record["ip_no"])
        if current is None or (record["imported_at"] or "") > (current["imported_at"] or ""):
            newest[record["ip_no"]] = record

    kept: list[dict] = []
    skipped: list[dict] = []
    for record in rows:
        if record["status"] != "discharged" and newest[record["ip_no"]] is not record:
            skipped.append(
                {
                    "source_row": record["source_row"],
                    "ip_no": record["ip_no"],
                    "patient_name": record["patient_name"],
                    "reason": "duplicate active admission; newer row was imported",
                }
            )
            continue
        kept.append(record)

    # ---- resolve duplicate live beds ------------------------------------
    beds_taken: dict[str, dict] = {}
    final: list[dict] = []
    for record in kept:
        bed = record["bed_code"]
        if bed and (active_bed_owner := beds_taken.get(bed)):
            record["bed_code"] = None
            record["room_raw"] = bed
            record["import_note"] = f"bed {bed} already occupied by row {active_bed_owner['source_row']}"
        elif bed:
            beds_taken[bed] = record
        final.append(record)

    for record in final:
        notes = []
        if record["bed_code"] is None and record["room_raw"]:
            notes.append(f"room '{record['room_raw']}' is not in the bed master; imported unassigned")
        if record.get("import_note"):
            notes.append(record.pop("import_note"))
        record["remarks"] = "; ".join(notes) if notes else None
        record.pop("room_raw", None)

    consultants = sorted({r["consultant"] for r in final if r["consultant"]})

    payload = {
        "generated_at": dt.datetime.now().isoformat(timespec="seconds"),
        "source": str(SOURCE),
        "wards": wards,
        "beds": beds,
        "payment_modes": [{"code": c, "name": n, "sort_order": i} for i, (c, n) in enumerate(PAYMENT_MODES)],
        "consultants": [{"name": name} for name in consultants],
        "admissions": final,
        "skipped": skipped,
        "stats": {
            "wards": len(wards),
            "beds": len(beds),
            "consultants": len(consultants),
            "admissions": len(final),
            "skipped": len(skipped),
            "unassigned_beds": sum(1 for r in final if not r["bed_code"]),
            "status": dict(Counter(r["status"] for r in final)),
            "payment_unmapped": sorted({r["payment_raw"] for r in final if r["payment_raw"] and not r["payment_code"]}),
        },
    }

    OUT.parent.mkdir(parents=True, exist_ok=True)
    OUT.write_text(json.dumps(payload, indent=2), encoding="utf-8")

    print(json.dumps(payload["stats"], indent=2))
    print(f"written: {OUT}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
