<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang('Errors.pageNotFound') ?> | 1TaxCares</title>

    <style>
        :root {
            --font-body: 'Inter', 'Segoe UI', Roboto, Arial, sans-serif;
            --font-display: 'Plus Jakarta Sans', 'Segoe UI', Roboto, Arial, sans-serif;
            --ink: #172234;
            --ink-soft: #485a71;
            --ink-muted: #6b7280;
            --surface: rgba(255, 255, 255, 0.94);
            --surface-soft: #f7fbff;
            --border-soft: rgba(15, 23, 42, 0.08);
            --border-strong: rgba(15, 23, 42, 0.14);
            --panel-navy: #0f172a;
            --brand-blue-start: #5b7cfa;
            --brand-blue-end: #2aa0ff;
            --brand-teal-start: #11998e;
            --brand-teal-end: #38ef7d;
            --brand-red-start: #ef4444;
            --brand-red-end: #b91c1c;
            --brand-orange-start: #f7971e;
            --brand-orange-end: #ffd200;
            --shadow-md: 0 12px 30px rgba(2, 6, 23, 0.10);
            --shadow-lg: 0 22px 60px rgba(2, 6, 23, 0.16);
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 20px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: var(--font-body);
            color: var(--ink);
            background:
                radial-gradient(circle at top right, rgba(239, 68, 68, 0.16), transparent 28%),
                radial-gradient(circle at top left, rgba(42, 160, 255, 0.18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(17, 153, 142, 0.18), transparent 34%),
                linear-gradient(180deg, #fff1f2 0%, #f8fafc 46%, #eef2ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
        }

        .error-page {
            width: min(100%, 760px);
            display: block;
        }

        .error-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(10px);
        }

        .error-card {
            padding: 42px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 255, 255, 0.92));
        }

        .error-card::before {
            content: "";
            position: absolute;
            inset: 0 auto auto 0;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(239, 68, 68, 0.16), transparent 72%);
            pointer-events: none;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            margin-bottom: 22px;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(239, 68, 68, 0.14);
        }

        .brand-logo {
            display: block;
            width: auto;
            height: 52px;
        }

        .error-code {
            margin: 0;
            font-family: var(--font-display);
            font-size: clamp(4.8rem, 12vw, 7.4rem);
            line-height: 0.9;
            letter-spacing: -0.07em;
            background: linear-gradient(135deg, var(--brand-red-start), var(--brand-orange-start));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .error-title {
            margin: 16px 0 0;
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1;
            letter-spacing: -0.04em;
            color: var(--ink);
        }

        .error-message {
            margin: 18px 0 0;
            max-width: 42rem;
            font-size: 1.02rem;
            line-height: 1.75;
            color: var(--ink-soft);
        }

        .error-message strong {
            color: var(--ink);
        }

        .debug-box {
            margin-top: 22px;
            padding: 16px 18px;
            border-radius: var(--radius-md);
            border: 1px solid rgba(247, 151, 30, 0.24);
            background: linear-gradient(135deg, rgba(247, 151, 30, 0.12), rgba(255, 210, 0, 0.10));
            color: #8a4b08;
            font-size: 0.95rem;
            line-height: 1.65;
        }

        .debug-box code {
            display: block;
            margin-top: 10px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(247, 151, 30, 0.18);
            color: #5f3708;
            white-space: pre-wrap;
            word-break: break-word;
            font-size: 0.92rem;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 30px;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0.82rem 1.2rem;
            border-radius: var(--radius-sm);
            border: 0;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        }

        .action-link:hover,
        .action-link:focus {
            transform: translateY(-1px);
        }

        .action-primary {
            background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
            color: #fff;
            box-shadow: 0 12px 24px rgba(42, 160, 255, 0.20);
        }

        .action-secondary {
            background: linear-gradient(135deg, var(--brand-blue-start), var(--brand-blue-end));
            color: #fff;
            border: 0;
            box-shadow: 0 12px 24px rgba(42, 160, 255, 0.20);
        }

        @media (max-width: 640px) {
            body {
                padding: 18px;
            }

            .error-card {
                padding: 24px;
            }

            .error-actions {
                flex-direction: column;
            }

            .action-link {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="error-page">
        <section class="error-card">
            <div class="brand-mark" aria-label="1TaxCares brand">
                <img src="<?= base_url('assets/images/mainlogo.png') ?>" alt="1TaxCares" class="brand-logo" loading="eager">
            </div>

            <p class="error-code">404</p>
            <h1 class="error-title"><?= lang('Errors.pageNotFound') ?></h1>

            <p class="error-message">
                <strong><?= lang('Errors.sorryCannotFind') ?></strong>
                The page may have been moved, removed, or the link may be outdated.
            </p>

            <?php if (ENVIRONMENT !== 'production') : ?>
                <div class="debug-box">
                    Development detail: the current request resolved to a missing route or view.
                    <code><?= esc($message) ?></code>
                </div>
            <?php endif; ?>

            <div class="error-actions">
                <a class="action-link action-primary" href="<?= site_url('/') ?>">Go Home</a>
                <a class="action-link action-secondary" href="javascript:history.back()">Go Back</a>
            </div>
        </section>
    </main>
</body>
</html>
