<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services Overview — Bespoke Business Solutions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy:      #0D1B2A;
      --navy-mid:  #1A2E45;
      --gold:      #C9A84C;
      --gold-pale: #F5EAC8;
      --off-white: #F9F7F3;
      --text:      #1A1A2E;
      --muted:     #6B7280;
      --border:    #E5E1D8;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { font-size: 15px; }
    body {
      font-family: 'Inter', sans-serif;
      color: var(--text);
      background: #fff;
      line-height: 1.65;
    }
    /* Print button — hidden on print */
    .print-bar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      background: var(--navy); padding: 0.75rem 2rem;
      display: flex; align-items: center; justify-content: space-between;
    }
    .print-bar span { color: rgba(255,255,255,0.55); font-size: 0.82rem; }
    .print-btn {
      background: var(--gold); color: var(--navy);
      border: none; padding: 0.5rem 1.5rem; border-radius: 2px;
      font-weight: 700; font-size: 0.85rem; cursor: pointer;
      font-family: 'Inter', sans-serif; letter-spacing: 0.04em;
    }
    .print-btn:hover { background: #dab55a; }
    @media print { .print-bar { display: none; } }

    /* Document wrapper */
    .doc { max-width: 900px; margin: 0 auto; padding: 5rem 3rem 4rem; }
    @media print { .doc { padding: 2rem; } }

    /* Cover */
    .cover {
      border-bottom: 4px solid var(--gold);
      padding-bottom: 3rem; margin-bottom: 3.5rem;
      display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1.5rem;
    }
    .brand-block { display: flex; align-items: center; gap: 0.85rem; }
    .brand-icon {
      width: 48px; height: 48px; background: var(--navy);
      border-radius: 2px; display: flex; align-items: center; justify-content: center;
    }
    .brand-icon span {
      font-family: 'Playfair Display', serif; font-weight: 800;
      font-size: 1.5rem; color: var(--gold);
    }
    .brand-name { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.1rem; color: var(--navy); line-height: 1.1; }
    .brand-sub  { font-size: 0.62rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold); }
    .doc-meta   { text-align: right; }
    .doc-meta p { font-size: 0.8rem; color: var(--muted); line-height: 1.9; }
    .cover-headline {
      margin-top: 3rem;
    }
    .cover-eyebrow {
      font-size: 0.72rem; font-weight: 700; letter-spacing: 0.2em;
      text-transform: uppercase; color: var(--gold); margin-bottom: 0.75rem;
    }
    .cover-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.6rem; font-weight: 800; color: var(--navy);
      line-height: 1.15; margin-bottom: 1.25rem;
    }
    .cover-intro {
      font-size: 1.05rem; color: var(--muted); max-width: 700px; line-height: 1.85;
    }
    .gold-line { width: 55px; height: 3px; background: var(--gold); margin: 1.5rem 0; }

    /* Intro section */
    .intro-box {
      background: var(--navy); border-radius: 3px; padding: 2.25rem 2.5rem;
      margin-bottom: 3.5rem;
      border-left: 4px solid var(--gold);
    }
    .intro-box h2 {
      font-family: 'Playfair Display', serif; color: #fff;
      font-size: 1.3rem; margin-bottom: 0.9rem;
    }
    .intro-box p { color: rgba(255,255,255,0.68); font-size: 0.95rem; line-height: 1.85; }

    /* Section headers */
    .section-number {
      font-size: 0.7rem; font-weight: 700; letter-spacing: 0.18em;
      text-transform: uppercase; color: var(--gold); margin-bottom: 0.4rem;
    }
    .section-heading {
      font-family: 'Playfair Display', serif;
      font-size: 1.75rem; font-weight: 700; color: var(--navy);
      margin-bottom: 0.5rem;
    }
    .section-desc {
      font-size: 0.95rem; color: var(--muted); max-width: 680px;
      line-height: 1.8; margin-bottom: 2rem;
    }
    .service-block { margin-bottom: 3.5rem; page-break-inside: avoid; }
    .service-block + .service-block { border-top: 1px solid var(--border); padding-top: 3.5rem; }

    /* Example cards */
    .examples-label {
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.18em;
      text-transform: uppercase; color: var(--navy);
      background: var(--gold-pale); display: inline-block;
      padding: 0.25rem 0.75rem; border-radius: 2px; margin-bottom: 1rem;
    }
    .example-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .example-card {
      background: var(--off-white);
      border-radius: 3px; padding: 1.25rem 1.5rem;
      border-left: 3px solid var(--gold);
    }
    .example-card h4 {
      font-family: 'Playfair Display', serif;
      font-size: 0.95rem; color: var(--navy); margin-bottom: 0.4rem;
    }
    .example-card p { font-size: 0.85rem; color: var(--muted); line-height: 1.7; }
    .example-card .client-type {
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.1em;
      text-transform: uppercase; color: var(--gold); margin-bottom: 0.5rem;
    }

    /* Deliverables list */
    .deliverables { margin-top: 1.25rem; }
    .deliverables h5 {
      font-size: 0.72rem; font-weight: 700; letter-spacing: 0.14em;
      text-transform: uppercase; color: var(--navy); margin-bottom: 0.6rem;
    }
    .deliverables ul { list-style: none; display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .deliverables li {
      font-size: 0.78rem; color: var(--navy);
      background: rgba(201,168,76,0.12);
      padding: 0.25rem 0.7rem; border-radius: 2px; font-weight: 500;
    }

    /* Closing / CTA */
    .closing {
      margin-top: 4rem; padding-top: 3rem;
      border-top: 4px solid var(--gold);
      display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 2rem;
    }
    .closing-left h2 {
      font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--navy); margin-bottom: 0.75rem;
    }
    .closing-left p { color: var(--muted); font-size: 0.92rem; line-height: 1.8; max-width: 480px; }
    .closing-right {
      background: var(--navy); border-radius: 3px; padding: 1.75rem 2rem; min-width: 240px;
    }
    .closing-right h4 { font-family: 'Playfair Display', serif; color: #fff; font-size: 1rem; margin-bottom: 1rem; }
    .closing-right p  { font-size: 0.82rem; color: rgba(255,255,255,0.55); line-height: 1.8; }
    .closing-right a  { color: var(--gold); text-decoration: none; font-weight: 600; }
    .footer-doc {
      margin-top: 3rem; padding-top: 1.5rem;
      border-top: 1px solid var(--border);
      display: flex; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
    }
    .footer-doc p { font-size: 0.75rem; color: #aaa; }
  </style>
</head>
<body>

<!-- Print bar -->
<div class="print-bar">
  <span>Bespoke Business Solutions — Services Overview Document</span>
  <button class="print-btn" onclick="window.print()">⬇ Save / Print PDF</button>
</div>

<div class="doc">

  <!-- ══════════════════════════════════════
       COVER
  ══════════════════════════════════════ -->
  <div class="cover">
    <div>
      <div class="brand-block">
        <div class="brand-icon"><span>B</span></div>
        <div>
          <div class="brand-name">Bespoke Business Solutions</div>
          <div class="brand-sub">Strategic Business Development</div>
        </div>
      </div>
    </div>
    <div class="doc-meta">
      <p>
        Prepared for: <strong>Prospective Client</strong><br>
        Document Type: Services Overview<br>
        Date: {{ now()->format('d F Y') }}<br>
        Version: 1.0 — Confidential
      </p>
    </div>
    <div class="cover-headline" style="width:100%">
      <p class="cover-eyebrow">What We Do & How We Do It</p>
      <h1 class="cover-title">
        A Complete Overview of Our<br>Business Development Services
      </h1>
      <div class="gold-line"></div>
      <p class="cover-intro">
        This document provides a detailed outline of the services offered by Bespoke Business Solutions,
        supplemented by real-world engagement examples. It is intended to help you understand how we work,
        what we deliver, and how our expertise can be applied to your specific business context —
        whether you are launching a new venture or leading an established organisation.
      </p>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       ABOUT US INTRO
  ══════════════════════════════════════ -->
  <div class="intro-box">
    <h2>About Bespoke Business Solutions</h2>
    <p>
      Bespoke Business Solutions is a professional business development consultancy that partners with
      founders, executives, and leadership teams to design and implement strategies that drive measurable,
      sustainable growth. With over 15 years of combined senior-level experience across 18+ industries,
      we have supported more than 200 organisations — from pre-revenue startups to established
      multi-national enterprises — in achieving transformative outcomes. Our work is always tailored,
      always accountable, and always results-driven.
    </p>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 1 — STARTUP LAUNCHPAD
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 01</p>
    <h2 class="section-heading">Startup Launchpad</h2>
    <p class="section-desc">
      Designed for entrepreneurs and founding teams at the idea, pre-revenue, or early-stage phase.
      The Startup Launchpad programme transforms a vision into a structured, fundable, market-ready
      business — laying the strategic and operational foundations required for sustainable growth.
      We work through every critical dimension: business model design, market validation, competitive
      positioning, legal structuring, and investor readiness.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Fintech Startup</p>
        <h4>Payment App — Concept to Series A</h4>
        <p>
          A two-person founding team approached us with a mobile payment concept targeting informal
          traders. We validated the market opportunity, designed the revenue model, developed the
          pitch deck, and guided the founders through three investor rounds — securing R12M in seed
          funding within 11 months of engagement.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Food &amp; Beverage Startup</p>
        <h4>Artisan Food Brand — Market Entry</h4>
        <p>
          A chef with a premium product range needed a business framework before approaching retailers.
          We developed the business model, defined the brand positioning, built a go-to-market plan,
          and structured the legal entity. The client secured listings with two major retail chains
          within 6 months of launch.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">SaaS / Tech</p>
        <h4>HR Software Platform — Pre-launch Strategy</h4>
        <p>
          A developer had built an HR management tool but lacked a commercial strategy. We conducted
          a competitive landscape analysis, defined the ideal customer profile, structured a SaaS
          pricing model, and built a sales and customer acquisition framework ahead of the public
          launch.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Professional Services</p>
        <h4>Boutique Legal Practice — Startup Blueprint</h4>
        <p>
          Two attorneys leaving a large firm needed guidance setting up independently. We designed
          the practice structure, developed the service offering, built financial projections, and
          created a client acquisition strategy — enabling a profitable first year without reliance
          on their previous firm's referral network.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>Business Model Canvas</li>
        <li>Market Validation Report</li>
        <li>Investor Pitch Deck</li>
        <li>Financial Projections (3-year)</li>
        <li>Go-to-Market Plan</li>
        <li>Legal &amp; Compliance Structure</li>
        <li>MVP Scope Definition</li>
        <li>Brand Positioning Framework</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 2 — GROWTH ARCHITECTURE
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 02</p>
    <h2 class="section-heading">Growth Architecture</h2>
    <p class="section-desc">
      Purpose-built for growing SMEs and scale-ups that have achieved initial traction but are hitting
      a growth ceiling. Growth Architecture is our flagship revenue and operational scaling service.
      We identify untapped growth channels, eliminate systemic bottlenecks, and build the repeatable
      systems and structures that allow your business to scale without losing quality or culture.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Logistics SME</p>
        <h4>Regional Courier — Tripling Revenue in 24 Months</h4>
        <p>
          A regional courier business with R8M turnover had plateaued for three years. We restructured
          their sales function, built a key accounts programme, introduced route optimisation, and
          diversified their service offering into last-mile e-commerce delivery. Revenue reached
          R27M within 24 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Professional Services</p>
        <h4>Accounting Firm — Systemising for Scale</h4>
        <p>
          A 12-person accounting firm was owner-dependent and unable to grow beyond a certain point.
          We redesigned the service delivery model, implemented workflow systems, built a business
          development function, and trained senior staff to take over client relationships — freeing
          the owner and enabling 40% year-on-year growth.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Retail Chain</p>
        <h4>Clothing Retailer — New Market Expansion</h4>
        <p>
          A 4-store clothing retailer wanted to expand to 12 stores over 3 years. We developed
          the site selection criteria, built the franchise model, created the store operations manual,
          and designed the capital raise strategy to fund expansion without diluting ownership.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">B2B Services</p>
        <h4>Marketing Agency — CRM &amp; Pipeline Overhaul</h4>
        <p>
          A creative agency was losing deals due to a disorganised sales process. We implemented
          a structured CRM system, built a new business pipeline, trained the team on consultative
          selling, and introduced a proposal methodology that improved their win rate from 22% to 51%
          in under 8 months.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>Growth Diagnostic Report</li>
        <li>Revenue Channel Strategy</li>
        <li>Sales Pipeline Architecture</li>
        <li>CRM Implementation</li>
        <li>Operational Systems Design</li>
        <li>Market Expansion Roadmap</li>
        <li>Competitor Analysis</li>
        <li>90-Day Growth Sprint Plan</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 3 — CORPORATE TRANSFORMATION
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 03</p>
    <h2 class="section-heading">Corporate Transformation</h2>
    <p class="section-desc">
      For established businesses and corporates facing stagnation, market disruption, or the need for
      significant internal change. Corporate Transformation engagements address structural, cultural,
      operational, and digital challenges at an organisational level. We partner with senior leadership
      teams to design and execute transformation programmes that are both ambitious and pragmatically
      executable.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Manufacturing</p>
        <h4>Industrial Group — Operational Restructure</h4>
        <p>
          A 200-person manufacturing group was experiencing margin compression and high staff turnover.
          We conducted an organisational review, redesigned the management structure, introduced a
          performance management framework, and led a cultural alignment initiative — reducing turnover
          by 35% and improving EBITDA margins by 6 percentage points within 18 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Financial Services</p>
        <h4>Insurance Brokerage — Digital Transformation</h4>
        <p>
          A traditional insurance brokerage was losing clients to digitally native competitors.
          We developed and managed a digital transformation roadmap — including CRM migration,
          online quoting tools, and a digital marketing strategy — transforming a paper-based
          business into a hybrid model that grew digital revenue by 180% over 2 years.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Retail / Consumer Goods</p>
        <h4>FMCG Distributor — Change Management</h4>
        <p>
          Following a merger, an FMCG distribution business faced significant internal resistance and
          cultural fragmentation. We facilitated a change management programme, aligned leadership
          across both legacy organisations, and rebuilt the unified operating model — ensuring the
          merger delivered its projected synergies without losing key talent.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Healthcare</p>
        <h4>Private Hospital Group — Leadership Development</h4>
        <p>
          A private hospital group identified a critical gap in its next generation of leaders.
          We designed and delivered a 12-month leadership development programme for 18 senior
          clinicians transitioning into management roles — improving decision-making quality,
          team performance scores, and reducing senior management dependency on the CEO.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>Organisational Diagnostic</li>
        <li>Transformation Roadmap</li>
        <li>Digital Readiness Assessment</li>
        <li>Change Management Programme</li>
        <li>Leadership Development Plan</li>
        <li>Culture Alignment Framework</li>
        <li>New Operating Model Design</li>
        <li>Executive Coaching (optional add-on)</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 4 — STRATEGIC PLANNING
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 04</p>
    <h2 class="section-heading">Strategic Planning</h2>
    <p class="section-desc">
      Every great business is guided by a clear, compelling strategic blueprint. Our Strategic Planning
      service equips leadership teams with a robust, evidence-based 3–5 year strategic plan and the
      execution tools to bring it to life. We facilitate leadership workshops, conduct environmental
      analysis, and translate insight into actionable, measurable strategic objectives.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Non-Profit Organisation</p>
        <h4>Development NGO — 5-Year Strategy</h4>
        <p>
          A large NGO operating across 4 provinces needed to redefine its strategic direction
          post-COVID. We facilitated a 3-day leadership lekgotla, developed the 5-year strategic
          plan, defined measurable impact KPIs, and aligned the board and executive committee — giving
          the organisation renewed clarity and donor confidence.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Property Development</p>
        <h4>Property Group — Annual Operating Plan</h4>
        <p>
          A property development company had a vision but no structured plan to execute it. We
          developed the annual operating plan, built a balanced scorecard with quarterly milestones,
          and established a management reporting cadence that enabled the board to track performance
          in real time.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Education</p>
        <h4>Private School Group — Growth Strategy</h4>
        <p>
          A private schooling group wanted to open three new campuses over 5 years. We developed
          the market selection criteria, assessed demand in target areas, modelled the financial
          viability of each campus, and built the implementation roadmap with dependency-mapped
          milestones.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Technology</p>
        <h4>IT Services Company — Board Strategy Day</h4>
        <p>
          An IT services business needed to align its board on the 3-year direction ahead of seeking
          private equity investment. We facilitated a full-day strategy session, synthesised the
          outputs into a concise strategic plan, and prepared the board pack that underpinned the
          company's successful PE raise at a 7x EBITDA valuation.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>SWOT &amp; PESTLE Analysis</li>
        <li>3–5 Year Strategic Plan</li>
        <li>Balanced Scorecard &amp; KPIs</li>
        <li>Annual Operating Plan</li>
        <li>Board Reporting Framework</li>
        <li>Strategy Facilitation Workshops</li>
        <li>Quarterly Review Cadence</li>
        <li>Strategic Risk Register</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 5 — FINANCIAL ENGINEERING
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 05</p>
    <h2 class="section-heading">Financial Engineering</h2>
    <p class="section-desc">
      Sound financial architecture is the backbone of every high-performing business. Our Financial
      Engineering service helps business owners and CFOs build the financial models, management
      frameworks, and capital strategies needed to optimise profitability, attract investment, and
      ensure long-term financial resilience. We translate complex financial data into decisions.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Hospitality</p>
        <h4>Restaurant Group — Margin Recovery</h4>
        <p>
          A 6-outlet restaurant group was profitable on paper but cash-poor. We conducted a full
          cost analysis, identified R2.4M in reclaimable costs, redesigned the menu pricing strategy,
          renegotiated supplier contracts, and restructured the working capital cycle — moving the
          group from a cash crisis to positive cash flow within 5 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Manufacturing / Export</p>
        <h4>Export Business — Capital Raise Strategy</h4>
        <p>
          A manufacturing business seeking R15M in growth capital had insufficient documentation for
          lenders. We built a bankable financial model, developed a compelling investor information
          memorandum, and prepared the management team for due diligence — securing the full R15M
          from a development finance institution within 4 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Retail</p>
        <h4>Multi-brand Retailer — Financial Forecasting</h4>
        <p>
          A retail group with 8 brands lacked accurate forecasting, making inventory and staffing
          decisions reactive. We built a consolidated financial model across all brands, introduced
          monthly reforecast disciplines, and trained the finance team — reducing stock waste by 18%
          and improving margin predictability significantly.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Tech / SaaS</p>
        <h4>SaaS Business — Unit Economics &amp; Pricing</h4>
        <p>
          A growing SaaS company had strong revenue but poor unit economics — low LTV and high
          churn were eroding growth. We redesigned the pricing model, built a cohort-level LTV/CAC
          analysis, restructured the subscription tiers, and developed a churn reduction programme
          that improved net revenue retention from 87% to 114%.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>Integrated Financial Model</li>
        <li>3-Year Forecast &amp; Scenarios</li>
        <li>Cost Reduction Analysis</li>
        <li>Pricing Strategy Review</li>
        <li>Cash Flow Management Plan</li>
        <li>Investor Information Memorandum</li>
        <li>Capital Raise Strategy</li>
        <li>Management Accounts Framework</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       SERVICE 6 — BRAND & MARKET POSITIONING
  ══════════════════════════════════════ -->
  <div class="service-block">
    <p class="section-number">Service 06</p>
    <h2 class="section-heading">Brand &amp; Market Positioning</h2>
    <p class="section-desc">
      In competitive markets, the businesses that win are those that stand for something distinctive
      and communicate it compellingly. Our Brand &amp; Market Positioning service helps you define
      exactly who you are, who you serve, and why customers should choose you — then builds the
      strategic framework to communicate that position consistently across every channel and touchpoint.
    </p>

    <div class="examples-label">Real-World Engagement Examples</div>
    <div class="example-grid">
      <div class="example-card">
        <p class="client-type">Professional Services</p>
        <h4>Engineering Consultancy — Repositioning</h4>
        <p>
          A civil engineering firm was perceived as a generalist in a market favouring specialists.
          We conducted a brand audit, defined three niche service verticals, repositioned the firm
          as a specialist infrastructure consultant, and rebuilt the marketing collateral — resulting
          in a 40% increase in proposal invitations from tier-1 clients within 12 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Consumer / Lifestyle</p>
        <h4>Wellness Brand — Value Proposition Redesign</h4>
        <p>
          A premium wellness brand was competing on features rather than meaning. We redefined the
          brand's emotional positioning, developed a new value proposition centred on transformation
          rather than product, and overhauled the customer journey — improving conversion rates
          by 65% and average order value by 28%.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">B2B Technology</p>
        <h4>IT Reseller — Market Segmentation</h4>
        <p>
          A broad-market IT reseller was spread too thin to compete effectively. We conducted market
          segmentation research, identified two high-margin verticals (healthcare and education),
          and repositioned the company as the specialist IT partner for those sectors — achieving
          a 55% revenue increase in targeted verticals over 18 months.
        </p>
      </div>
      <div class="example-card">
        <p class="client-type">Financial Services</p>
        <h4>Wealth Management Firm — Brand Differentiation</h4>
        <p>
          A boutique wealth management firm was struggling to differentiate from large banks.
          We developed a compelling narrative around intergenerational wealth and personalised
          service, created the full brand architecture, and developed a client acquisition strategy
          anchored in referral networks — growing AUM by R180M in year one post-relaunch.
        </p>
      </div>
    </div>

    <div class="deliverables">
      <h5>Key Deliverables</h5>
      <ul>
        <li>Brand Architecture Document</li>
        <li>Market Segmentation Analysis</li>
        <li>Value Proposition Canvas</li>
        <li>Competitive Differentiation Map</li>
        <li>Positioning Statement</li>
        <li>Customer Persona Profiles</li>
        <li>Messaging &amp; Tone of Voice Guide</li>
        <li>Channel Strategy Framework</li>
      </ul>
    </div>
  </div>

  <!-- ══════════════════════════════════════
       CLOSING / CTA
  ══════════════════════════════════════ -->
  <div class="closing">
    <div class="closing-left">
      <h2>Ready to Start the Conversation?</h2>
      <p>
        Every engagement begins with a no-obligation discovery conversation where we learn about your
        business, your goals, and your challenges. There is no cost, no commitment, and no generic
        sales pitch. Just a focused, senior-level discussion about how Bespoke Business Solutions can
        add meaningful value to your organisation.
      </p>
      <br>
      <p>
        All engagements are governed by a confidentiality agreement. Your business information
        is never shared, stored beyond the engagement, or used for any purpose other than delivering
        your results.
      </p>
    </div>
    <div class="closing-right">
      <h4>Get In Touch</h4>
      <p>
        <strong style="color:#fff;">Email</strong><br>
        <a href="mailto:info@bespokebusinessolutions.com">info@bespokebusinessolutions.com</a>
      </p>
      <br>
      <p>
        <strong style="color:#fff;">Website</strong><br>
        <a href="https://bespokebusinessolutions.com">bespokebusinessolutions.com</a>
      </p>
      <br>
      <p>
        <strong style="color:#fff;">Location</strong><br>
        <span>Johannesburg, South Africa</span>
      </p>
    </div>
  </div>

  <div class="footer-doc">
    <p>&copy; {{ now()->format('Y') }} Bespoke Business Solutions. All rights reserved.</p>
    <p>This document is confidential and intended solely for the named recipient.</p>
  </div>

</div><!-- /doc -->
</body>
</html>

