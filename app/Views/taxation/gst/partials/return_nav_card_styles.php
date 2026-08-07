<style>
  .gr-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.2rem;
  }

  @media (max-width: 1100px) {
    .gr-cards {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 760px) {
    .gr-cards {
      grid-template-columns: 1fr;
    }
  }

  .gr-card {
    border-radius: var(--radius-lg);
    padding: 1.8rem 1.5rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    position: relative;
    overflow: hidden;
    transition: box-shadow .25s, transform .25s;
    cursor: pointer;
    text-decoration: none;
    color: #fff;
    background: var(--card-gradient);
    box-shadow: 0 8px 28px var(--card-shadow);
  }

  .gr-card:hover {
    box-shadow: 0 18px 52px var(--card-shadow);
    transform: translateY(-5px);
    color: #fff;
  }

  .gr-card::before,
  .gr-card::after {
    content: "";
    position: absolute;
    border-radius: 999px;
    background: rgba(255,255,255,.12);
  }

  .gr-card::before {
    width: 180px;
    height: 180px;
    top: -80px;
    right: -40px;
  }

  .gr-card::after {
    width: 100px;
    height: 100px;
    bottom: -35px;
    left: 30%;
    background: rgba(255,255,255,.08);
  }

  .gr-card-top {
    display: flex;
    align-items: center;
    gap: 1rem;
    z-index: 1;
  }

  .gr-card-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.3);
    color: #fff;
  }

  .gr-card-label {
    font-size: 1.5rem;
    font-family: var(--font-display);
    font-weight: 800;
    color: #fff;
    line-height: 1.05;
  }

  .gr-card-sublabel {
    font-size: .75rem;
    font-weight: 700;
    color: rgba(255,255,255,.82);
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-top: .2rem;
  }

  .gr-card-desc {
    font-size: .875rem;
    color: rgba(255,255,255,.88);
    line-height: 1.6;
    z-index: 1;
    margin: 0;
  }

  .gr-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: .85rem;
    border-top: 1px solid rgba(255,255,255,.2);
    font-size: .83rem;
    font-weight: 800;
    color: #fff;
    z-index: 1;
  }

  .gr-card-footer i {
    transition: transform .22s;
  }

  .gr-card:hover .gr-card-footer i {
    transform: translateX(6px);
  }

  .gr-back {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    font-size: .85rem;
    font-weight: 700;
    color: var(--ink-soft);
    text-decoration: none;
    margin-bottom: 1rem;
    transition: color .15s;
  }

  .gr-back:hover {
    color: var(--brand-blue-start);
  }
</style>
