<!-- Module-wide background only (no heading) -->
<style>
  body.panel-body {
    background:
      radial-gradient(circle at top left, rgba(91, 124, 250, 0.14), transparent 24%),
      radial-gradient(circle at top right, rgba(32, 201, 151, 0.12), transparent 22%),
      linear-gradient(180deg, #eef3fb 0%, #f7f9fc 42%, #edf2f7 100%);
    background-attachment: fixed;
  }

  .panel-page {
    position: relative;
  }

  .panel-page::before,
  .panel-page::after {
    content: "";
    position: fixed;
    inset: auto;
    border-radius: 999px;
    pointer-events: none;
    z-index: 0;
    filter: blur(4px);
  }

  .panel-page::before {
    top: 7rem;
    right: -4rem;
    width: 14rem;
    height: 14rem;
    background: radial-gradient(circle, rgba(91, 124, 250, 0.18), transparent 68%);
  }

  .panel-page::after {
    bottom: 2rem;
    left: -5rem;
    width: 18rem;
    height: 18rem;
    background: radial-gradient(circle, rgba(32, 201, 151, 0.13), transparent 70%);
  }

  .panel-page-inner {
    position: relative;
    z-index: 1;
  }
</style>