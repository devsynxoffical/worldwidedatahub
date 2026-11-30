# WorldWide DataHub SEO: Week 2 report (30 Nov 2026)

Plan week 2 of 13 (audit and technical). Everything below is live on the site, deployed
through GitHub Actions.

## 1. First results check (Search Console)

Data runs to 28 Nov, so only **4 days** fall after the 24 Nov title changes. That's too early for
firm conclusions, but it gives an early signal.

| Measure (4 days before vs 4 days after) | Before (20–23 Nov) | After (25–28 Nov) |
|---|---|---|
| Impressions, 15 retitled pages + homepage | 126 | **167 (+33%)** |
| Clicks, same pages | 7 | 5 |
| Impressions, whole site | 1,072 | 872 (−19%) |
| Site average position (daily trend) | ~45 | ~50 |

Page-level movement (average position before → after): Afghanistan 12.5 → **9.9**, Forex
25 → **15.3**, UAE consumer 24 → **16**, WhatsApp page 6.6 → 10.4 (impressions doubled from 23 to
49), Qatar 3.1 → 18.5, Iraq 10.3 → 34.1, Saudi 19.5 → 75.

**Reading:** the retitled pages are being shown more often even while the site as a whole dips.
Position swings this large over 4 days are normal re-ranking noise after title changes, so we
judge them on 9 Dec (2 weeks of data).

**Issue found:** `/product/russia-companies-database/` (462 impressions at position 9 in the
earlier 28 days) has had almost no impressions since about 17 Nov, **before** any of our changes.
Owner action: run Search Console → URL Inspection on that URL and check that it is indexed and
the product is still published.

## 2. Work completed this week

| # | Change | Why it helps |
|---|---|---|
| 1 | **Google Fonts served from the site** (Muli/Mulish 400–800 and Staatliches, latin subset, `font-display: swap`, Muli 400 preloaded) instead of fonts.googleapis.com | One less outside connection before text can render; faster first paint; better Core Web Vitals |
| 2 | **Shop and category product images:** responsive image with `srcset`, sized for the card, instead of the full-size original upload; lazy loading | Much smaller pages on category and shop listings (often several MB less); faster mobile loading |
| 3 | **Image alt text:** any product image with empty alt now uses the product name (product page gallery, related products); 7 regional homepage banners got alt text | About 1,000 product images become readable to Google Images and screen readers |
| 4 | **Organization structured data** on the homepage (name, logo, email, phone from the header settings), merged with Yoast's entity via the same `@id` | Helps Google and AI search identify the brand; supports a knowledge panel and AEO/GEO |
| 5 | **5 more priority pages:** new titles, descriptions and FAQ for USA consumer, UK company, Canada companies, Australia consumer and Singapore company | Targets the two largest markets (US and UK impressions at positions 37–60) and three more key countries |
| 6 | **GA4 conversion tracking:** purchase, begin_checkout, add_to_cart, generate_lead (sample request and lead form) and contact (WhatsApp, phone, email clicks) | For the first time we can measure leads and sales coming from Google search |

Priority coverage now: **20 pages with optimized titles and descriptions, 19 products with an
FAQ.**

## 3. Owner actions

1. **GA4:** in Google Analytics → Admin → Events, mark `generate_lead` (and `contact` if wanted) as
   **key events**. `purchase` is a key event already. Events start appearing within 24–48 hours.
2. **Russia companies page:** URL Inspection in Search Console (see section 1).
3. **Still blocking the audit and the biggest ranking fixes:**
   - approval of `docs/duplicate-merge-proposal.md` (31 groups)
   - live-site access or a Screaming Frog export
   - WordPress Application Password
   - the data update date (April 2025 or 2026)
4. **Stripe test order** (card field fixed on 28 Nov).

## 4. Next week (Week 3)

- 9 Dec: two-week ranking comparison (scheduled).
- Hub content and internal links for the top country hubs (needs WordPress access).
- Duplicate merges (needs approval).
- Category and blog content preparation: briefs for blog articles 1 to 4.
