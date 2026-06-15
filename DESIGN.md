# FULL DESIGN SYSTEM — LaporKampus PNC
Version: 1.0
Design Language: Dark Academic Dashboard
Framework Target: Laravel Blade / React / Flutter / Figma
Theme Type: Dark Blue Gradient Modern UI

---

# 1. DESIGN PHILOSOPHY

LaporKampus PNC menggunakan konsep:

- Modern Academic Dashboard
- Dark Elegant Interface
- Calm Blue Atmosphere
- Clean Professional Layout
- Minimal Visual Noise
- Soft Rounded Components
- High Readability
- Consistent Component Hierarchy

Design harus terasa:
- Profesional
- Modern
- Teknologis
- Aman
- Akademik
- Tidak ramai
- Tidak neon berlebihan

---

# 2. GLOBAL DESIGN RULES

## DO
- Gunakan dark mode
- Gunakan aksen biru
- Gunakan spacing lega
- Gunakan rounded modern UI
- Gunakan typography clean
- Gunakan soft shadow
- Gunakan card dark solid

## DON'T
- Jangan gunakan warna random
- Jangan gunakan gradient rainbow
- Jangan gunakan border putih terang
- Jangan gunakan glow berlebihan
- Jangan gunakan font selain Poppins
- Jangan gunakan icon filled besar
- Jangan gunakan animasi berlebihan
- Jangan membuat layout padat

---

# 3. COLOR SYSTEM

## PRIMARY COLORS

### Dark Navy
```css
#050816
```

### Deep Blue
```css
#10234D
```

### Royal Blue
```css
#2E5FBF
```

### Accent Blue
```css
#1E90FF
```

### Light Gradient Blue
```css
#5B86D9
```

---

# 4. NEUTRAL COLORS

## White
```css
#FFFFFF
```

## Soft White
```css
#E5E7EB
```

## Gray Text
```css
#9CA3AF
```

## Card Background
```css
#0A1020
```

## Secondary Dark
```css
#111827
```

---

# 5. MAIN BACKGROUND

## Global Background

```css
background: linear-gradient(
    135deg,
    #1A376E 0%,
    #3E68B7 50%,
    #5B86D9 100%
);
```

## Rules
- Wajib digunakan di semua page utama
- Jangan diganti warna lain
- Jangan gunakan gradient tambahan

---

# 6. TYPOGRAPHY SYSTEM

## Font Family

```css
font-family: 'Poppins', sans-serif;
```

---

## Font Hierarchy

### H1
```css
font-size: 42px;
font-weight: 700;
line-height: 52px;
```

### H2
```css
font-size: 32px;
font-weight: 600;
```

### H3
```css
font-size: 24px;
font-weight: 600;
```

### Body Large
```css
font-size: 18px;
font-weight: 400;
```

### Body Normal
```css
font-size: 16px;
font-weight: 400;
```

### Small Text
```css
font-size: 12px;
font-weight: 400;
```

---

# 7. LAYOUT SYSTEM

## Main Layout

```txt
---------------------------------------------------
| SIDEBAR |             MAIN CONTENT              |
---------------------------------------------------
```

---

# 8. SIDEBAR DESIGN

## Width

```css
width: 260px;
```

## Background

```css
background-color: #020817;
```

## Sidebar Rules
- Fixed left
- Full height
- Vertical navigation
- Dark solid background
- No transparency
- No glass effect

---

# 9. LOGO AREA

## Layout

```txt
[ Logo ] LaporKampus PNC
          Politeknik Negeri Cilacap
```

---

## Logo Box

```css
width: 42px;
height: 42px;
border-radius: 12px;
background: #10234D;
```

---

## Title Style

```css
font-size: 16px;
font-weight: 600;
color: white;
```

## Subtitle Style

```css
font-size: 12px;
color: #9CA3AF;
```

---

# 10. SIDEBAR MENU

## Menu Item

```css
height: 48px;
border-radius: 12px;
padding-left: 18px;
display: flex;
align-items: center;
gap: 14px;
```

---

## Default State

```css
color: #D1D5DB;
background: transparent;
```

---

## Active State

```css
background: #102A5C;
color: #1E90FF;
```

---

## Hover State

```css
background: rgba(255,255,255,0.05);
transition: 0.3s ease;
```

---

# 11. ICON SYSTEM

## Icon Style
- Outline icon only
- Thin stroke
- Modern minimalist
- Lucide preferred

## Icon Size

```css
20px
```

## Active Icon Color

```css
#1E90FF
```

---

# 12. USER PROFILE CARD

## Position
Bottom sidebar

---

## Card Style

```css
background: #1E3A70;
border-radius: 14px;
padding: 12px;
```

---

## Structure

```txt
[ Avatar ] Name
           Email
                     Logout Icon
```

---

## Avatar

```css
width: 38px;
height: 38px;
border-radius: 10px;
```

---

# 13. MAIN CONTENT

## Container

```css
padding: 40px;
```

---

## Rules
- Content rata kiri
- Jangan center semua isi
- Gunakan spacing lega

---

# 14. PAGE TITLE

## Example
"Manajemen Mahasiswa"

---

## Style

```css
font-size: 42px;
font-weight: 700;
color: white;
```

---

# 15. CARD SYSTEM

## Default Card

```css
background: #070D1B;
border-radius: 18px;
padding: 24px;
box-shadow: 0 4px 20px rgba(0,0,0,0.25);
```

---

## Hover Card

```css
transform: translateY(-2px);
transition: 0.3s ease;
```

---

# 16. STUDENT CARD

## Height

```css
height: 92px;
```

---

## Layout

```txt
[ Icon ] Yasir
```

---

## Spacing

```css
gap: 16px;
margin-top: 24px;
```

---

# 17. AVATAR / ICON BOX

## Style

```css
width: 38px;
height: 38px;
border-radius: 10px;
background: #0D1B35;
```

---

## Icon Color

```css
color: #1E90FF;
```

---

# 18. BUTTON SYSTEM

## Primary Button

```css
background: #1E90FF;
color: white;
border-radius: 12px;
height: 48px;
padding: 0 20px;
```

---

## Hover

```css
opacity: 0.9;
transition: 0.3s;
```

---

## Secondary Button

```css
background: #111827;
color: white;
border: 1px solid rgba(255,255,255,0.08);
```

---

# 19. INPUT SYSTEM

## Input Style

```css
background: #0A1020;
border: 1px solid rgba(255,255,255,0.05);
border-radius: 12px;
height: 48px;
padding: 0 16px;
color: white;
```

---

## Focus State

```css
border-color: #1E90FF;
outline: none;
```

---

# 20. TABLE DESIGN

## Table Background

```css
background: #070D1B;
border-radius: 18px;
```

---

## Table Header

```css
background: #10234D;
color: white;
```

---

## Table Row Hover

```css
background: rgba(255,255,255,0.03);
```

---

# 21. MODAL DESIGN

## Modal Background

```css
background: #0A1020;
border-radius: 20px;
```

---

## Overlay

```css
background: rgba(0,0,0,0.6);
backdrop-filter: blur(4px);
```

---

# 22. SHADOW SYSTEM

## Standard Shadow

```css
box-shadow: 0 4px 20px rgba(0,0,0,0.25);
```

---

## Large Shadow

```css
box-shadow: 0 10px 30px rgba(0,0,0,0.35);
```

---

# 23. BORDER RADIUS SYSTEM

| Component | Radius |
|---|---|
| Button | 12px |
| Card | 18px |
| Modal | 20px |
| Input | 12px |
| Sidebar Menu | 12px |
| Avatar | 10px |

---

# 24. SPACING SYSTEM

## Global Gap

```css
gap: 16px;
```

## Section Margin

```css
margin-top: 24px;
```

## Large Section

```css
margin-top: 40px;
```

---

# 25. RESPONSIVE SYSTEM

## Tablet
- Sidebar tetap ada
- Width mengecil
- Card grid jadi 2 kolom

---

## Mobile
- Sidebar collapse drawer
- Content full width
- Card stack vertical

---

# 26. ANIMATION RULES

## Allowed
- Hover lift
- Soft fade
- Smooth transition

## Forbidden
- Bounce animation
- Flash animation
- Neon glow animation

---

# 27. COMPONENT CONSISTENCY RULES

Semua page wajib:
- Menggunakan sidebar yang sama
- Menggunakan background gradient yang sama
- Menggunakan card style yang sama
- Menggunakan typography yang sama
- Menggunakan spacing yang sama

---

# 28. FORBIDDEN CHANGES

Agent TIDAK BOLEH:
- Mengubah warna utama
- Mengubah font
- Mengubah struktur layout
- Menambahkan warna selain biru
- Menambahkan glass effect berat
- Menambahkan gradient baru
- Menggunakan UI colorful

---

# 29. RECOMMENDED STACK

## Frontend
- TailwindCSS
- React
- Laravel Blade
- Flutter

## Icons
- Lucide Icons
- Heroicons

## Animation
- Framer Motion

---

# 30. FIGMA RULES

## Grid
- 12 column grid
- 24px margin

## Frame
Desktop:
```txt
1440 x 1024
```

---

# 31. DESIGN PERSONALITY

UI harus terasa:
- Calm
- Premium
- Modern
- Academic
- Structured
- Stable
- Elegant

---

# 32. ACCESSIBILITY

## Contrast
- Text harus readable
- Jangan gunakan opacity terlalu rendah

## Minimum Text Size
```css
12px
```

---

# 33. DARK MODE ONLY

Sistem ini:
- FULL DARK MODE
- Tidak memiliki light mode
- Semua komponen mengikuti dark palette

---

# 34. COMPONENT PRIORITY

1. Navigation clarity
2. Readability
3. Consistent spacing
4. Consistent blue accents
5. Modern rounded UI

---

# 35. FINAL RULE FOR AGENTS

Jika membuat page baru:
- Ikuti seluruh design system ini
- Jangan improvisasi warna
- Jangan mengubah layout
- Jangan membuat style baru
- Semua page HARUS terlihat berasal dari sistem yang sama
- Pertahankan identitas dark-blue academic dashboard