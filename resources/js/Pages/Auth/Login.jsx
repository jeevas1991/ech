import { Head, useForm } from '@inertiajs/react';
import { useState } from 'react';

export default function Login() {
    const { data, setData, post, processing, errors, reset } = useForm({
        username: '',
        password: '',
        remember: true,
    });
    const [showPassword, setShowPassword] = useState(false);

    const submit = (event) => {
        event.preventDefault();
        post('/login', {
            onFinish: () => reset('password'),
        });
    };

    return (
        <>
            <Head title="Sign in" />
            <div className="ech-login">
                <div className="card overflow-hidden">
                    <div className="card-header-strip" />
                    <div className="card-body p-4 p-sm-5">
                        <div className="text-center mb-4">
                            <img src="/images/logo.png" alt="East Coast Hospitals" className="ech-login-logo mb-3" />
                            <p className="text-muted small mb-0">Inpatient census &amp; discharge board</p>
                        </div>

                        <form onSubmit={submit} noValidate>
                            <div className="mb-3">
                                <label className="form-label small fw-semibold" htmlFor="username">Username</label>
                                <input
                                    id="username"
                                    type="text"
                                    autoComplete="username"
                                    autoFocus
                                    className={`form-control ${errors.username ? 'is-invalid' : ''}`}
                                    value={data.username}
                                    onChange={(event) => setData('username', event.target.value)}
                                    required
                                />
                                {errors.username && <div className="invalid-feedback">{errors.username}</div>}
                            </div>

                            <div className="mb-3">
                                <label className="form-label small fw-semibold" htmlFor="password">Password</label>
                                <div className="input-group">
                                    <input
                                        id="password"
                                        type={showPassword ? 'text' : 'password'}
                                        autoComplete="current-password"
                                        className={`form-control ${errors.password ? 'is-invalid' : ''}`}
                                        value={data.password}
                                        onChange={(event) => setData('password', event.target.value)}
                                        required
                                    />
                                    <button
                                        type="button"
                                        className="btn btn-outline-secondary ech-password-toggle"
                                        onClick={() => setShowPassword((visible) => !visible)}
                                        aria-label={showPassword ? 'Hide password' : 'Show password'}
                                        aria-pressed={showPassword}
                                        title={showPassword ? 'Hide password' : 'Show password'}
                                    >
                                        <i className={showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'} />
                                    </button>
                                </div>
                                {errors.password && <div className="invalid-feedback d-block">{errors.password}</div>}
                            </div>

                            <div className="form-check mb-3">
                                <input
                                    id="remember"
                                    type="checkbox"
                                    className="form-check-input"
                                    checked={data.remember}
                                    onChange={(event) => setData('remember', event.target.checked)}
                                />
                                <label className="form-check-label small" htmlFor="remember">
                                    Keep me signed in on this screen
                                </label>
                            </div>

                            <button type="submit" className="btn btn-primary w-100 py-2 fw-semibold" disabled={processing}>
                                {processing ? 'Signing in…' : 'Sign in'}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </>
    );
}
