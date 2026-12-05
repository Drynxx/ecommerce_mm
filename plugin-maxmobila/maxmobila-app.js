/**
 * MaxMobila - Headless Outlet Store App
 * Identical frontend engine extracted from MaxMobila.html
 * Supports standalone mode & WordPress/WooCommerce integration
 */
(function() {
  'use strict';

  const DEFAULT_DATA = {
  "store": {
    "name": "MaxMobila",
    "tagline": "Outlet · mobilă din Germania",
    "phone": "+40 700 000 000",
    "phoneRaw": "+40700000000",
    "email": "contact@maxmobila.ro",
    "city": "Satu Mare",
    "address": "Showroom & depozit, Satu Mare",
    "freeShipOverRON": 2500,
    "warrantyYears": 2
  },
  "calc": {
    "fx": 5.05,
    "transportEUR": 18,
    "lossPct": 0.1,
    "good": 2.5,
    "marginal": 1.5
  },
  "categories": [
    {
      "id": "canapele",
      "name": "Canapele & colțare"
    },
    {
      "id": "fotolii",
      "name": "Fotolii & taburete"
    },
    {
      "id": "paturi",
      "name": "Paturi"
    },
    {
      "id": "noptiere",
      "name": "Noptiere"
    },
    {
      "id": "dulapuri",
      "name": "Dulapuri"
    },
    {
      "id": "comode",
      "name": "Comode"
    },
    {
      "id": "mese",
      "name": "Mese"
    },
    {
      "id": "scaune",
      "name": "Scaune"
    },
    {
      "id": "masute",
      "name": "Măsuțe"
    },
    {
      "id": "birouri",
      "name": "Birouri"
    }
  ],
  "states": [
    {
      "id": "nou",
      "name": "Nou",
      "short": "Nou, în ambalaj original",
      "desc": "Produs nou, nefolosit, în cutia originală. Surplus de stoc sau colecție trecută din magazinele din Germania."
    },
    {
      "id": "resigilat",
      "name": "Resigilat",
      "short": "Desfăcut, nefolosit",
      "desc": "Cutia a fost deschisă (retur sau verificare), produsul nu a fost folosit. Complet, verificat de noi."
    },
    {
      "id": "expus",
      "name": "Expus",
      "short": "Din showroom",
      "desc": "A stat expus în showroom. Poate avea urme minime de manipulare, fără defecte de funcționare."
    },
    {
      "id": "defecte",
      "name": "Mici defecte",
      "short": "Defect estetic descris",
      "desc": "Are un defect estetic mic, descris exact pe pagina produsului și arătat în poze. Prețul e redus pe măsură."
    }
  ],
  "products": [
    {
      "id": "m00",
      "cat": "canapele",
      "name": "Canapea Bigsofa Verona",
      "material": "textil",
      "color": "verde oliv",
      "dims": null,
      "state": "nou",
      "newRON": 3590,
      "priceRON": 2229,
      "buyEUR": 110,
      "stock": 1,
      "img": "p00"
    },
    {
      "id": "m01",
      "cat": "canapele",
      "name": "Canapea 3 locuri Nuvola",
      "material": "textil",
      "color": "alb crem",
      "dims": null,
      "state": "resigilat",
      "newRON": 5890,
      "priceRON": 3059,
      "buyEUR": 184,
      "stock": 2,
      "img": "p01"
    },
    {
      "id": "m02",
      "cat": "canapele",
      "name": "Canapea 3,5 locuri Cognac",
      "material": "piele",
      "color": "maro închis",
      "dims": null,
      "state": "expus",
      "newRON": 7790,
      "priceRON": 3659,
      "buyEUR": 266,
      "stock": 1,
      "img": "p02"
    },
    {
      "id": "m03",
      "cat": "paturi",
      "name": "Pat tapițat Linea 140×200 cu ladă",
      "material": "catifea",
      "color": "gri",
      "dims": null,
      "state": "nou",
      "newRON": 1586,
      "priceRON": 979,
      "buyEUR": 74,
      "stock": 3,
      "img": "p03"
    },
    {
      "id": "m04",
      "cat": "paturi",
      "name": "Pat tapițat Siena 160×200",
      "material": "textil",
      "color": "bej",
      "dims": null,
      "state": "defecte",
      "newRON": 2490,
      "priceRON": 949,
      "buyEUR": 47,
      "stock": 1,
      "img": "p04",
      "defect": "Mică adâncitură pe partea laterală stângă."
    },
    {
      "id": "m05",
      "cat": "paturi",
      "name": "Pat tapițat Nox 160×200 cu LED și USB",
      "material": "textil",
      "color": "gri",
      "dims": null,
      "state": "resigilat",
      "newRON": 2072,
      "priceRON": 1079,
      "buyEUR": 39,
      "stock": 4,
      "img": "p05"
    },
    {
      "id": "m06",
      "cat": "paturi",
      "name": "Pat extensibil Duo 90/180×200",
      "material": "textil",
      "color": "bej",
      "dims": null,
      "state": "nou",
      "newRON": 2519,
      "priceRON": 1559,
      "buyEUR": 156,
      "stock": 2,
      "img": "p06"
    },
    {
      "id": "m07",
      "cat": "paturi",
      "name": "Pat Alba 160×200",
      "material": "pal melaminat",
      "color": "alb / crom",
      "dims": null,
      "state": "expus",
      "newRON": 599,
      "priceRON": 279,
      "buyEUR": 3,
      "stock": 1,
      "img": "p07"
    },
    {
      "id": "m08",
      "cat": "paturi",
      "name": "Pat tapițat Oslo 160×200",
      "material": "textil",
      "color": "gri",
      "dims": null,
      "state": "nou",
      "newRON": 2267,
      "priceRON": 1409,
      "buyEUR": 102,
      "stock": 1,
      "img": "p08"
    },
    {
      "id": "m09",
      "cat": "dulapuri",
      "name": "Șifonier Kira 120 cm",
      "material": "pal melaminat",
      "color": "alb",
      "dims": "120 × 196 × 53,5 cm",
      "state": "resigilat",
      "newRON": 719,
      "priceRON": 369,
      "buyEUR": 3,
      "stock": 2,
      "img": "p09"
    },
    {
      "id": "m10",
      "cat": "dulapuri",
      "name": "Dulap Linz 225 cm cu oglindă",
      "material": "pal melaminat",
      "color": "alb / crom",
      "dims": "225 × 210 × 58 cm",
      "state": "expus",
      "newRON": 1490,
      "priceRON": 699,
      "buyEUR": 28,
      "stock": 1,
      "img": "p10"
    },
    {
      "id": "m11",
      "cat": "dulapuri",
      "name": "Dulap Riva 129 cm",
      "material": "pal melaminat",
      "color": "stejar / alb",
      "dims": "128,7 × 200 × 54 cm",
      "state": "nou",
      "newRON": 1690,
      "priceRON": 1049,
      "buyEUR": 63,
      "stock": 3,
      "img": "p11"
    },
    {
      "id": "m12",
      "cat": "dulapuri",
      "name": "Dulap Mini 81 cm",
      "material": "pal melaminat",
      "color": "alb",
      "dims": "81 × 176 × 51,1 cm",
      "state": "defecte",
      "newRON": 329,
      "priceRON": 129,
      "buyEUR": 3,
      "stock": 1,
      "img": "p12",
      "defect": "Tapițerie cu o mică decolorare pe spătar, zona din spate."
    },
    {
      "id": "m13",
      "cat": "scaune",
      "name": "Scaun Tono",
      "material": "metal, textil",
      "color": "gri închis",
      "dims": null,
      "state": "resigilat",
      "newRON": 90,
      "priceRON": 47,
      "buyEUR": 3,
      "stock": 4,
      "img": "p13"
    },
    {
      "id": "m14",
      "cat": "scaune",
      "name": "Scaun Tono",
      "material": "metal, textil",
      "color": "gri",
      "dims": null,
      "state": "nou",
      "newRON": 90,
      "priceRON": 56,
      "buyEUR": 3,
      "stock": 2,
      "img": "p14"
    },
    {
      "id": "m15",
      "cat": "scaune",
      "name": "Scaun Mila",
      "material": "metal, textil",
      "color": "bej",
      "dims": null,
      "state": "expus",
      "newRON": 239,
      "priceRON": 109,
      "buyEUR": 3,
      "stock": 1,
      "img": "p15"
    },
    {
      "id": "m16",
      "cat": "scaune",
      "name": "Scaun cu brațe Rombo",
      "material": "metal, textil",
      "color": "gri / negru",
      "dims": null,
      "state": "nou",
      "newRON": 199,
      "priceRON": 119,
      "buyEUR": 3,
      "stock": 1,
      "img": "p16"
    },
    {
      "id": "m17",
      "cat": "scaune",
      "name": "Scaun rotativ cu brațe Arco",
      "material": "lemn, metal, textil",
      "color": "taupe",
      "dims": null,
      "state": "resigilat",
      "newRON": 499,
      "priceRON": 259,
      "buyEUR": 4,
      "stock": 2,
      "img": "p17"
    },
    {
      "id": "m18",
      "cat": "scaune",
      "name": "Scaun cu brațe Luna",
      "material": "metal, textil",
      "color": "crem",
      "dims": null,
      "state": "expus",
      "newRON": 259,
      "priceRON": 119,
      "buyEUR": 3,
      "stock": 1,
      "img": "p18"
    },
    {
      "id": "m19",
      "cat": "birouri",
      "name": "Birou Nova 120 cm",
      "material": "metal, PAL",
      "color": "alb",
      "dims": "120 × 55 × 76 cm",
      "state": "nou",
      "newRON": 1090,
      "priceRON": 679,
      "buyEUR": 27,
      "stock": 3,
      "img": "p19"
    },
    {
      "id": "m20",
      "cat": "birouri",
      "name": "Birou Fjord 140 cm",
      "material": "lemn, PAL",
      "color": "alb / stejar",
      "dims": "140 × 45-60 × 76 cm",
      "state": "defecte",
      "newRON": 859,
      "priceRON": 329,
      "buyEUR": 7,
      "stock": 1,
      "img": "p20",
      "defect": "Zgârietură fină de ~2 cm pe latura din spate, nu se vede la montaj."
    },
    {
      "id": "m21",
      "cat": "birouri",
      "name": "Birou Compact 91 cm",
      "material": "PAL",
      "color": "stejar",
      "dims": "91,5 × 50 × 75 cm",
      "state": "resigilat",
      "newRON": 249,
      "priceRON": 129,
      "buyEUR": 3,
      "stock": 4,
      "img": "p21"
    },
    {
      "id": "m22",
      "cat": "birouri",
      "name": "Birou Wave 140 cm",
      "material": "PAL lucios",
      "color": "alb / gri",
      "dims": "140 × 55 × 76 cm",
      "state": "nou",
      "newRON": 999,
      "priceRON": 619,
      "buyEUR": 24,
      "stock": 2,
      "img": "p22"
    },
    {
      "id": "m24",
      "cat": "canapele",
      "name": "Colțar extensibil Bruno 294×173",
      "material": "textil",
      "color": "gri",
      "dims": null,
      "state": "expus",
      "newRON": 5690,
      "priceRON": 2669,
      "buyEUR": 122,
      "stock": 1,
      "img": "p24"
    },
    {
      "id": "m25",
      "cat": "canapele",
      "name": "Colțar electric Relax 284×183",
      "material": "textil",
      "color": "grej",
      "dims": null,
      "state": "nou",
      "newRON": 9990,
      "priceRON": 6189,
      "buyEUR": 671,
      "stock": 1,
      "img": "p25"
    },
    {
      "id": "m26",
      "cat": "fotolii",
      "name": "Balansoar Nordic",
      "material": "lemn, textil",
      "color": "roz",
      "dims": null,
      "state": "resigilat",
      "newRON": 499,
      "priceRON": 259,
      "buyEUR": 3,
      "stock": 2,
      "img": "p26"
    },
    {
      "id": "m27",
      "cat": "fotolii",
      "name": "Fotoliu Velvet",
      "material": "textil",
      "color": "albastru",
      "dims": null,
      "state": "expus",
      "newRON": 369,
      "priceRON": 169,
      "buyEUR": 3,
      "stock": 1,
      "img": "p27"
    },
    {
      "id": "m28",
      "cat": "fotolii",
      "name": "Taburet Puff",
      "material": "lemn, textil",
      "color": "grej",
      "dims": null,
      "state": "nou",
      "newRON": 269,
      "priceRON": 169,
      "buyEUR": 3,
      "stock": 3,
      "img": "p28"
    },
    {
      "id": "m29",
      "cat": "fotolii",
      "name": "Fotoliu de masaj Zen",
      "material": "textil",
      "color": "gri",
      "dims": null,
      "state": "defecte",
      "newRON": 7390,
      "priceRON": 2809,
      "buyEUR": 167,
      "stock": 1,
      "img": "p29",
      "defect": "Lipsă un capac decorativ la șurub — inclus în colet un înlocuitor."
    },
    {
      "id": "m30",
      "cat": "noptiere",
      "name": "Noptieră Cara 40 cm",
      "material": "PAL",
      "color": "cașmir",
      "dims": "40 × 55 × 48 cm",
      "state": "resigilat",
      "newRON": 279,
      "priceRON": 149,
      "buyEUR": 3,
      "stock": 4,
      "img": "p30"
    },
    {
      "id": "m31",
      "cat": "noptiere",
      "name": "Noptieră suspendată Flo",
      "material": "PAL",
      "color": "cașmir",
      "dims": "50 × 16 × 40 cm",
      "state": "nou",
      "newRON": 229,
      "priceRON": 139,
      "buyEUR": 3,
      "stock": 2,
      "img": "p31"
    },
    {
      "id": "m32",
      "cat": "noptiere",
      "name": "Noptieră Artisan",
      "material": "stejar",
      "color": "stejar",
      "dims": "42 × 28 × 30 cm",
      "state": "expus",
      "newRON": 499,
      "priceRON": 229,
      "buyEUR": 3,
      "stock": 1,
      "img": "p32"
    },
    {
      "id": "m33",
      "cat": "noptiere",
      "name": "Noptieră Cara 40 cm",
      "material": "PAL",
      "color": "alb",
      "dims": "40 × 55 × 48 cm",
      "state": "nou",
      "newRON": 199,
      "priceRON": 119,
      "buyEUR": 3,
      "stock": 1,
      "img": "p33"
    },
    {
      "id": "m34",
      "cat": "noptiere",
      "name": "Noptieră Graf 46 cm",
      "material": "PAL",
      "color": "grafit",
      "dims": "46 × 61 × 42 cm",
      "state": "resigilat",
      "newRON": 319,
      "priceRON": 169,
      "buyEUR": 3,
      "stock": 2,
      "img": "p34"
    },
    {
      "id": "m35",
      "cat": "comode",
      "name": "Comodă Tall 80 cm",
      "material": "PAL",
      "color": "alb",
      "dims": "80 × 103 × 48 cm",
      "state": "expus",
      "newRON": 449,
      "priceRON": 209,
      "buyEUR": 3,
      "stock": 1,
      "img": "p35"
    },
    {
      "id": "m36",
      "cat": "comode",
      "name": "Comodă Mini 60 cm",
      "material": "PAL",
      "color": "alb",
      "dims": "60 × 70 × 30 cm",
      "state": "nou",
      "newRON": 139,
      "priceRON": 86,
      "buyEUR": 3,
      "stock": 3,
      "img": "p36"
    },
    {
      "id": "m37",
      "cat": "comode",
      "name": "Comodă Wide 160 cm",
      "material": "PAL",
      "color": "alb / beton",
      "dims": "160 × 82 × 35 cm",
      "state": "defecte",
      "newRON": 599,
      "priceRON": 229,
      "buyEUR": 3,
      "stock": 1,
      "img": "p37",
      "defect": "Colț ușor ciobit la bază (3 mm)."
    },
    {
      "id": "m38",
      "cat": "comode",
      "name": "Comodă cu uși Mix 139 cm",
      "material": "PAL",
      "color": "alb / stejar",
      "dims": "139 × 90 × 34 cm",
      "state": "resigilat",
      "newRON": 599,
      "priceRON": 309,
      "buyEUR": 3,
      "stock": 4,
      "img": "p38"
    },
    {
      "id": "m39",
      "cat": "comode",
      "name": "Comodă Wide 160 cm",
      "material": "PAL",
      "color": "alb",
      "dims": "160 × 79 × 48 cm",
      "state": "nou",
      "newRON": 719,
      "priceRON": 449,
      "buyEUR": 17,
      "stock": 2,
      "img": "p39"
    },
    {
      "id": "m40",
      "cat": "mese",
      "name": "Masă ovală Terra 200×110",
      "material": "lemn, ceramică",
      "color": "alb marmorat / stejar",
      "dims": "200 × 110 × 75 cm",
      "state": "expus",
      "newRON": 1790,
      "priceRON": 839,
      "buyEUR": 61,
      "stock": 1,
      "img": "p40"
    },
    {
      "id": "m41",
      "cat": "mese",
      "name": "Masă rotundă Cono Ø120",
      "material": "lemn, ceramică",
      "color": "alb / nuc",
      "dims": "120 × 120 × 75 cm",
      "state": "nou",
      "newRON": 1290,
      "priceRON": 799,
      "buyEUR": 37,
      "stock": 1,
      "img": "p41"
    },
    {
      "id": "m42",
      "cat": "mese",
      "name": "Masă extensibilă Cross 180–220",
      "material": "metal, PAL",
      "color": "stejar / negru",
      "dims": "180-220 × 100 × 75 cm",
      "state": "resigilat",
      "newRON": 1190,
      "priceRON": 619,
      "buyEUR": 14,
      "stock": 2,
      "img": "p42"
    },
    {
      "id": "m43",
      "cat": "mese",
      "name": "Masă Live Edge 200×100",
      "material": "lemn masiv, metal",
      "color": "nuc / negru",
      "dims": "200 × 100 × 76 cm",
      "state": "expus",
      "newRON": 3490,
      "priceRON": 1639,
      "buyEUR": 165,
      "stock": 1,
      "img": "p43"
    },
    {
      "id": "m44",
      "cat": "mese",
      "name": "Masă Metro 120×75",
      "material": "metal, ceramică",
      "color": "antracit",
      "dims": "120 × 75 × 75 cm",
      "state": "nou",
      "newRON": 399,
      "priceRON": 249,
      "buyEUR": 3,
      "stock": 3,
      "img": "p44"
    },
    {
      "id": "m45",
      "cat": "mese",
      "name": "Masă extensibilă Stone 130–190",
      "material": "metal, sticlă, ceramică",
      "color": "antracit",
      "dims": "130-190 × 100 × 77 cm",
      "state": "defecte",
      "newRON": 4390,
      "priceRON": 1669,
      "buyEUR": 124,
      "stock": 1,
      "img": "p45",
      "defect": "Mică adâncitură pe partea laterală stângă."
    },
    {
      "id": "m46",
      "cat": "masute",
      "name": "Măsuță Curve",
      "material": "lemn masiv",
      "color": "nuc",
      "dims": null,
      "state": "resigilat",
      "newRON": 549,
      "priceRON": 289,
      "buyEUR": 3,
      "stock": 4,
      "img": "p46"
    },
    {
      "id": "m47",
      "cat": "masute",
      "name": "Măsuță Ball Ø45",
      "material": "lemn, metal",
      "color": "stejar / negru",
      "dims": "45 × 45 × 50 cm",
      "state": "nou",
      "newRON": 699,
      "priceRON": 429,
      "buyEUR": 10,
      "stock": 2,
      "img": "p47"
    },
    {
      "id": "m48",
      "cat": "masute",
      "name": "Măsuță Scandi Ø40",
      "material": "lemn, PAL",
      "color": "alb",
      "dims": "40 × 40 × 40 cm",
      "state": "expus",
      "newRON": 249,
      "priceRON": 119,
      "buyEUR": 3,
      "stock": 1,
      "img": "p48"
    },
    {
      "id": "m49",
      "cat": "masute",
      "name": "Set 3 măsuțe Tower",
      "material": "metal, PAL",
      "color": "negru",
      "dims": null,
      "state": "nou",
      "newRON": 189,
      "priceRON": 119,
      "buyEUR": 3,
      "stock": 1,
      "img": "p49"
    }
  ],
  "shipping": [
    {
      "id": "curier",
      "name": "Curier (colete mici)",
      "priceRON": 49,
      "days": "2–4 zile",
      "maxRON": 800
    },
    {
      "id": "camion",
      "name": "Livrare cu camionul",
      "priceRON": 249,
      "days": "3–7 zile"
    },
    {
      "id": "ridicare",
      "name": "Ridicare din depozit Satu Mare",
      "priceRON": 0,
      "days": "după confirmare"
    }
  ],
  "payments": [
    {
      "id": "ramburs",
      "name": "Ramburs la livrare",
      "note": "Plătești când primești marfa."
    },
    {
      "id": "card",
      "name": "Card online",
      "note": "Visa / Mastercard (demo în prototip)."
    },
    {
      "id": "op",
      "name": "Transfer bancar (OP)",
      "note": "Primești factură proformă pe email."
    }
  ],
  "services": [
    {
      "id": "montaj",
      "name": "Montaj la domiciliu",
      "priceRON": 149
    }
  ],
  "faq": [
    [
      "Ce înseamnă mobilă outlet din Germania?",
      "Aducem direct din Germania surplus de stoc, colecții trecute, retururi și produse din expoziție. Aceleași produse care se vând acolo la preț întreg, la noi la preț de outlet."
    ],
    [
      "Ce diferență e între Nou, Resigilat, Expus și Mici defecte?",
      "Fiecare produs are starea scrisă pe card și pe pagină. La „Mici defecte” descriem exact ce are și unde, ca să știi ce cumperi."
    ],
    [
      "Pot vedea produsul înainte să-l cumpăr?",
      "Da. Toate produsele sunt în depozitul din Satu Mare. Ne suni, programăm vizita și îl vezi pe viu."
    ],
    [
      "Faceți montaj?",
      "Da, montaj la domiciliu la 149 lei pe produs. Îl bifezi în coș."
    ],
    [
      "Am garanție?",
      "Da, 2 ani garanție pe toate produsele, inclusiv cele resigilate sau expuse. La „Mici defecte”, garanția nu acoperă defectul descris."
    ],
    [
      "Pot returna?",
      "Da, în 14 zile de la livrare, conform legii, dacă produsul e în starea în care l-ai primit."
    ]
  ]
};

  const decEnt = s => s == null ? s : String(s).replace(/&amp;|&#0?38;/g, '&').replace(/&quot;/g, '"').replace(/&#0?39;/g, "'");
  const DATA = (window.MAXMOBILA_DATA && typeof window.MAXMOBILA_DATA === 'object')
    ? Object.assign({}, DEFAULT_DATA, window.MAXMOBILA_DATA)
    : DEFAULT_DATA;
  if (Array.isArray(DATA.categories)) {
    DATA.categories = DATA.categories.map(c => ({ ...c, name: decEnt(c.name) }));
  }
  if (Array.isArray(DATA.products)) {
    DATA.products = DATA.products.map(p => ({ ...p, name: decEnt(p.name) }));
  }

const TODAY = new Date();
const S = DATA.store, C = DATA.calc;
const ONLINE_ORDER_ENABLED = false;

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const lei = n => Math.round(n).toLocaleString('ro-RO') + ' lei';
const byId = (a, id) => {
  const needle = String(id ?? '').toLowerCase();
  return a.find(x => String(x.id).toLowerCase() === needle || (x.wc_id && String(x.wc_id).toLowerCase() === needle));
};
const I = {
  cart:'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>',
  plus:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M12 5v14M5 12h14"/></svg>',
  phone:'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>',
  pin:'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>',
  check:'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>',
  shield:'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
  truck:'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
  arrow:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>',
  whatsapp:'<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.2-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6.1-.1.3-.4.4-.5.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5s-.7-1.7-.9-2.3c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.4 1.4 3.6c.2.2 2.4 3.7 5.8 5.1.8.3 1.4.6 1.9.7.8.3 1.5.2 2.1.1.7-.1 1.7-.7 1.9-1.4.3-.7.3-1.3.2-1.4-.1-.2-.3-.3-.6-.4zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg>',
  share:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
  calendar:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
  sliders:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><circle cx="9" cy="6" r="2.2" fill="#fff"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="15" cy="12" r="2.2" fill="#fff"/><line x1="4" y1="18" x2="20" y2="18"/><circle cx="10" cy="18" r="2.2" fill="#fff"/></svg>',
  sort:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4v16M4 8l4-4 4 4M16 20V4M12 16l4 4 4-4"/></svg>',
  chev:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>',
  close:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>',
  zoom:'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.35" y2="16.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>'
};

const fmtCode = id => {
  const u = String(id || '').toUpperCase();
  return u.startsWith('MX-') ? u : 'MX-' + u;
};

/* ---------- state derivat ---------- */
const CAT = Object.fromEntries(DATA.categories.map(c => [c.id, c]));
const ST = Object.fromEntries(DATA.states.map(s => [s.id, s]));
const P = DATA.products.map(p => {
  const price = Number(p.priceRON) || 0;
  const was = Math.max(Number(p.newRON) || price, price);
  const cost = ((Number(p.buyEUR) || 0) + C.transportEUR) / (1 - C.lossPct) * C.fx;
  const mult = cost > 0 ? price / cost : 0;
  const disc = was > price && was > 0 ? Math.max(0, Math.round((1 - price / was) * 100)) : 0;
  return { ...p, newRON: was, priceRON: price, costRON: cost, profitRON: price - cost, mult,
    verdict: mult >= C.good ? 'BUN' : mult >= C.marginal ? 'Marginal' : 'NU',
    disc,
    reserved: !!p.reserved,
    featured: !!p.featured };
});
const inCat = id => P.filter(p => p.cat === id);
const discItems = P.filter(p => p.disc > 0);
const maxDisc = discItems.length ? Math.max(...discItems.map(p => p.disc)) : 0;
const avgDisc = discItems.length ? Math.round(discItems.reduce((a, p) => a + p.disc, 0) / discItems.length) : 0;
if (!window.MAXMOBILA_ASSETS_URL) {
  const currentScript = document.currentScript;
  if (currentScript && currentScript.src) {
    window.MAXMOBILA_ASSETS_URL = currentScript.src.substring(0, currentScript.src.lastIndexOf('/') + 1) + 'assets/images/';
  } else {
    window.MAXMOBILA_ASSETS_URL = '/wp-content/plugins/plugin-maxmobila/assets/images/';
  }
}

const PLACEHOLDER_SVG = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300"><rect width="400" height="300" fill="#F5F4F0"/><g fill="none" stroke="#B5B2A8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><rect x="135" y="110" width="130" height="65" rx="8"/><path d="M120 140h15v42h-15zM265 140h15v42h-15zM135 175h130M142 175v18M258 175v18"/></g><text x="200" y="222" text-anchor="middle" fill="#8E8B82" font-family="sans-serif" font-size="13" font-weight="600">MaxMobila Showroom</text></svg>');

const imgUrl = (p) => {
  if (!p) return PLACEHOLDER_SVG;
  if (p.custom_img) return p.custom_img;
  if (window.MAXMOBILA_ASSETS_URL && p.img) {
    return window.MAXMOBILA_ASSETS_URL + p.img + '.webp';
  }
  if (typeof IMGS !== 'undefined' && p.img && IMGS[p.img]) {
    return IMGS[p.img];
  }
  return PLACEHOLDER_SVG;
};
const img = (p, cls) => `<img src="${imgUrl(p)}" alt="${esc(p ? p.name : '')}"${cls ? ` class="${cls}"` : ''} loading="lazy">`;
const cap = v => v ? String(v).charAt(0).toUpperCase() + String(v).slice(1) : '';
const stOf = p => ST[p && p.state] || { id: (p && p.state) || 'nou', name: cap(p && p.state) || 'Nou', short: '', desc: '' };
const catOf = p => CAT[p && p.cat] || { id: (p && p.cat) || '', name: cap(p && p.cat) || 'Mobilier' };
const stBadge = p => `<span class="st ${esc(p.state)}">${esc(stOf(p).name)}</span>`;
const meta = p => [p.material, p.color].filter(Boolean).map(esc).join(' · ');

/* ---------- coș ---------- */
let CART = { items: {}, svc: {}, ship: null, pay: 'ramburs', type: 'pf' };
let FORM = {}, ERR = [], PQ = 1; const ORDERS = {};
try { const s = JSON.parse(localStorage.getItem('mx_cart') || 'null'); if (s) CART = { ...CART, ...s }; } catch (e) {}
const save = () => { try { localStorage.setItem('mx_cart', JSON.stringify(CART)); } catch (e) {} };
const lines = () => Object.entries(CART.items).map(([id, q]) => { const p = byId(P, id); return p ? { p, q, tot: p.priceRON * q } : null; }).filter(Boolean);
const count = () => lines().reduce((a, l) => a + l.q, 0);
function totals(){
  const L = lines(), sub = L.reduce((a, l) => a + l.tot, 0), was = L.reduce((a, l) => a + l.p.newRON * l.q, 0);
  const big = L.some(l => l.p.priceRON > DATA.shipping[0].maxRON);
  const ships = DATA.shipping.map(s => ({ ...s, disabled: s.id === 'curier' && big, cost: s.id !== 'ridicare' && sub >= S.freeShipOverRON ? 0 : s.priceRON }));
  let ship = byId(ships, CART.ship); if (!ship || ship.disabled) ship = big ? byId(ships, 'camion') : byId(ships, 'curier');
  const units = count();
  const svc = DATA.services.filter(s => CART.svc[s.id]).map(s => ({ ...s, q: units, tot: s.priceRON * units }));
  const svcTot = svc.reduce((a, s) => a + s.tot, 0);
  return { L, sub, was, big, ships, ship, svc, svcTot, total: sub + svcTot + (L.length ? ship.cost : 0) };
}
function add(id, q){ const p = byId(P, id); if (!p) return; if ((p.stock || 0) <= 0) { toast('Acest produs nu mai este disponibil în stoc.'); return; } q = q || 1; CART.items[p.id] = Math.min(p.stock, (CART.items[p.id] || 0) + q); save(); renderTop(); toast(`Adăugat în coș: ${esc(p.name)}`, '#/cos', 'Vezi coșul'); const cm = document.getElementById('maxmobila-cos-embed'); if (cm) cm.innerHTML = V.cos(); }
function setQ(id, d){ const p = byId(P, id); if (!p) return; const n = (CART.items[id] || 0) + d; if (n <= 0 || p.stock <= 0) delete CART.items[id]; else CART.items[id] = Math.min(p.stock, n); save(); render(true); const cm = document.getElementById('maxmobila-cos-embed'); if (cm) cm.innerHTML = V.cos(); }
function del(id){ delete CART.items[id]; save(); render(true); const cm = document.getElementById('maxmobila-cos-embed'); if (cm) cm.innerHTML = V.cos(); }
function toggleSvc(id){ CART.svc[id] = !CART.svc[id]; save(); render(true); const cm = document.getElementById('maxmobila-cos-embed'); if (cm) cm.innerHTML = V.cos(); }
function setShip(id){ CART.ship = id; save(); render(true); const cm = document.getElementById('maxmobila-cos-embed'); if (cm) cm.innerHTML = V.cos(); const chm = document.getElementById('maxmobila-checkout-embed'); if (chm) chm.innerHTML = V.checkout(); }
function setPay(id){ CART.pay = id; save(); render(true); const chm = document.getElementById('maxmobila-checkout-embed'); if (chm) chm.innerHTML = V.checkout(); }
function setType(t){ CART.type = t; save(); render(true); const chm = document.getElementById('maxmobila-checkout-embed'); if (chm) chm.innerHTML = V.checkout(); }
let tT; function toast(m, h, l){ const t = document.getElementById('toast'); t.innerHTML = `<span>${m}</span>${h ? `<a href="${h}">${l}</a>` : ''}`; t.classList.add('show'); clearTimeout(tT); tT = setTimeout(() => t.classList.remove('show'), 3000); }

/* ---------- chrome ---------- */
const logoUrl = (window.MAXMOBILA_ASSETS_URL || '/wp-content/plugins/plugin-maxmobila/assets/images/') + 'logo-maxmobila.png';
const logoDarkUrl = (window.MAXMOBILA_ASSETS_URL || '/wp-content/plugins/plugin-maxmobila/assets/images/') + 'logo-maxmobila-white.png';
const anpcSalUrl = (window.MAXMOBILA_ASSETS_URL || '/wp-content/plugins/plugin-maxmobila/assets/images/') + 'anpc-sal.png';
const logoHTML = `<img src="${logoUrl}" alt="MaxMobila Outlet" class="logo-img" width="220" height="54" loading="eager">`;
const logoFooterHTML = `<img src="${logoDarkUrl}" alt="MaxMobila Outlet" class="logo-img" width="220" height="54" loading="lazy">`;
const anpcHTML = `<div class="anpc-wrap"><a href="https://reclamatiisal.anpc.ro/" target="_blank" rel="noopener noreferrer nofollow" class="anpc-sal-link" title="ANPC — Soluționarea Alternativă a Litigiilor"><img src="${anpcSalUrl}" alt="ANPC — Soluționarea Alternativă a Litigiilor (SAL)" width="250" height="50" loading="lazy"></a></div>`;

const HOME_URL_CLEAN = (window.MAXMOBILA_HOME_URL || (location.origin + '/')).replace(/\/+$/, '');
const IS_HOME_PATH = (function() {
  try {
    const hp = new URL(HOME_URL_CLEAN + '/', location.origin).pathname.replace(/\/+$/, '');
    const cp = (location.pathname || '/').replace(/\/+$/, '');
    return cp === hp;
  } catch (e) {
    return (location.pathname || '/') === '/';
  }
})();

function renderTop(){
  const { page, q } = parse();
  const activeCats = page === 'produse' ? splitParam(q, 'cat') : page === 'produs' ? [(byId(P, parse().id) || {}).cat].filter(Boolean) : [];
  const promoLeft = maxDisc > 0 ? `OUTLET · până la −${maxDisc}% față de prețul nou din Germania` : 'OUTLET · Mobilă din Germania verificată în showroom';
  const homeHref = IS_HOME_PATH ? '#/acasa' : esc(HOME_URL_CLEAN + '/');
  document.getElementById('promo').innerHTML = `<span>${promoLeft}</span><span class="sp"></span><span class="o">Showroom & depozit în ${esc(S.city)} · ${ONLINE_ORDER_ENABLED ? 'Livrare în toată țara' : 'Rezervă gratuit 48h în magazin'}</span>`;
  document.getElementById('hdr').innerHTML = `<a class="logo" href="${homeHref}" aria-label="MaxMobila, acasă">${logoHTML}</a>
    <form class="search" onsubmit="event.preventDefault();go('#/produse?s='+encodeURIComponent(this.s.value))"><input id="s" name="s" placeholder="Caută canapea, pat, dulap…" value="${page === 'produse' ? esc(q.get('s') || '') : ''}"><button>Caută</button></form>
    <div class="hlinks"><a class="hl" href="#/contact">${I.pin}<span class="t">Showroom</span></a>${ONLINE_ORDER_ENABLED ? `<a class="hl cartb" href="#/cos">${I.cart}<span class="t">Coș</span>${count() ? `<span class="n">${count()}</span>` : ''}</a>` : ''}</div>`;
  const hotLink = maxDisc > 0
    ? `<a class="hot" href="#/produse?sort=disc">Reduceri −${maxDisc}%</a>`
    : (P.length ? `<a class="hot" href="#/produse">Toate produsele (${P.length})</a>` : '');
  document.getElementById('cats').innerHTML = DATA.categories.map(c => `<a href="#/produse?cat=${esc(c.id)}" class="${activeCats.includes(c.id) ? 'on' : ''}">${esc(c.name)}</a>`).join('') + hotLink;
}
function renderStatic(){
  const ftrCats = DATA.categories.length
    ? DATA.categories.slice(0, 6).map(c => `<a href="#/produse?cat=${esc(c.id)}">${esc(c.name)}</a>`).join('')
    : '<a href="#/produse">Catalog produse</a>';
  const homeHref = IS_HOME_PATH ? '#/acasa' : esc(HOME_URL_CLEAN + '/');
  document.getElementById('ftr').innerHTML = `<div class="wrap"><div class="cols">
    <div><a class="logo" href="${homeHref}" aria-label="MaxMobila, acasă">${logoFooterHTML}</a><p style="font-size:14px;max-width:320px;margin-top:14px">Mobilă adusă direct din Germania: surplus de stoc, colecții trecute, retururi și expoziție. Showroom și depozit în ${esc(S.city)}.</p></div>
    <div><h5>Categorii</h5>${ftrCats}</div>
    <div><h5>Informații</h5><a href="#/despre">Cum funcționează outlet-ul</a><a href="#/acasa?f=1">Întrebări frecvente</a><a href="#/contact">Showroom & contact</a>${ONLINE_ORDER_ENABLED ? '<a href="#/cos">Coșul meu</a>' : ''}</div>
    <div><h5>Contact</h5><span style="display:block;font-size:14px;user-select:all">${esc(S.phone)}</span><span style="display:block;font-size:14px;user-select:all">${esc(S.email)}</span><span style="display:block;font-size:14px">${esc(S.address)}</span></div>
  </div><div class="bot"><span>© ${TODAY.getFullYear()} ${esc(S.name)}</span>${anpcHTML}</div></div>`;
}

/* ---------- componente ---------- */
let RECENT_IDS = [];
let FAV_IDS = {};
try { RECENT_IDS = JSON.parse(localStorage.getItem('mx_recent') || '[]'); } catch(e) {}
try { FAV_IDS = JSON.parse(localStorage.getItem('mx_favs') || '{}'); } catch(e) {}

const card = p => {
  const isFav = !!FAV_IDS[p.id];
  const rightPill = p.reserved
    ? '<span class="tr rsv-pill">REZERVAT</span>'
    : (p.disc > 0 ? `<span class="tr off">−${p.disc}%</span>` : '');
  return `<article class="pc${p.reserved ? ' is-reserved' : ''}">
  <a class="ph" href="#/produs/${esc(p.id)}">${img(p)}</a>
  <span class="tl">${stBadge(p)}</span>${rightPill}
  <div class="bd"><span class="pc-brand">COLECȚIA GERMANIA</span><a href="#/produs/${esc(p.id)}"><h3>${esc(p.name)}</h3></a>
    <div class="meta">${meta(p)}${p.dims ? `<br>${esc(p.dims)}` : ''}</div>
    <div class="pr"><div>${p.newRON > p.priceRON ? `<div class="was">Preț nou: <s>${lei(p.newRON)}</s></div>` : ''}<div class="price num">${lei(p.priceRON)}</div></div>
      <div class="pc-acts"><button type="button" class="pc-fav ${isFav ? 'on' : ''}" onclick="toggleFav('${esc(p.id)}',this)" aria-label="Favorite" title="Adaugă la favorite">${isFav ? '♥' : '♡'}</button>${ONLINE_ORDER_ENABLED && !p.reserved ? `<button type="button" class="addb" onclick="add('${esc(p.id)}')" aria-label="Adaugă în coș" title="Adaugă în coș">${I.cart}</button>` : ''}</div></div></div></article>`;
};
const head = (title, sub, crumbs) => `<section class="pagehead"><div class="wrap"><div class="crumb"><a href="#/acasa">Acasă</a>${(crumbs || []).map(([h, l]) => ` / ${h ? `<a href="${h}">${l}</a>` : l}`).join('')}</div><h1>${title}</h1>${sub ? `<p>${sub}</p>` : ''}</div></section>`;

/* ========================= VIEWS ========================= */
const V = {};
V.acasa = () => {
  const featHero = P.filter(x => x.featured && !x.reserved);
  const demoHero = [byId(P, 'm00'), byId(P, 'm43'), byId(P, 'm04')].filter(x => x && !featHero.includes(x));
  const restHero = P.filter(x => !featHero.includes(x) && !demoHero.includes(x));
  const hero = [...featHero, ...demoHero, ...restHero].slice(0, 3);
  const top = [...P].sort((a, b) => (Number(!!b.featured) - Number(!!a.featured)) || (Number(!!a.reserved) - Number(!!b.reserved)) || (b.disc - a.disc)).slice(0, 8);
  const collageHtml = hero.length
    ? hero.map((p, i) => `<a class="tile ${i ? '' : 'big'}" href="#/produs/${esc(p.id)}">${img(p)}${p.reserved ? '<span class="off rsv-pill">REZERVAT</span>' : (p.disc > 0 ? `<span class="off">−${p.disc}%</span>` : '')}<span class="tag">${p.newRON > p.priceRON ? `<small>${lei(p.newRON)}</small>` : ''}<b class="num">${lei(p.priceRON)}</b></span></a>`).join('')
    : `<div class="tile big" style="grid-column:1/-1;text-align:center;padding:36px 24px"><div><div class="eyebrow">Showroom ${esc(S.city)}</div><h3 style="font:800 22px var(--fd);margin:8px 0">Pregătim lotul nou de mobilier din Germania</h3><p style="color:var(--mut);font-size:14px;max-width:380px;margin:0 auto">Piesele noi sunt verificate și fotografiate în depozit înainte de publicare.</p></div></div>`;
  return `
<section class="hero"><div class="wrap g">
  <div><div class="eyebrow">Direct din Germania</div>
    <h1>Mobilă nemțească.<br><em>Preț de outlet.</em></h1>
    <p class="lead">Canapele, paturi, mese și dulapuri din surplusul magazinelor din Germania. Fiecare piesă are starea scrisă clar: nou, resigilat, expus sau cu mici defecte.</p>
    <div class="ctas"><a class="btn red" href="${maxDisc > 0 ? '#/produse?sort=disc' : '#/produse'}">${maxDisc > 0 ? 'Vezi reducerile' : 'Vezi catalogul'} ${I.arrow}</a><a class="btn outl" href="#/produse">Toate produsele</a></div>
    <div class="hstats"><div><b class="num">${P.length}</b><span>produse în stoc</span></div>${avgDisc > 0 ? `<div><b class="num">−${avgDisc}%</b><span>reducere medie</span></div>` : `<div><b>100%</b><span>verificate în depozit</span></div>`}<div><b>${S.warrantyYears || 2} ani</b><span>garanție</span></div></div>
  </div>
  <div class="collage">${collageHtml}</div>
</div></section>

${DATA.categories.length ? `<section class="sec white"><div class="wrap">
  <div class="sh"><div><h2>Categorii</h2><p>Alege camera, noi avem piesa.</p></div><a class="more" href="#/produse">Toate cele ${P.length} de produse</a></div>
  <div class="catgrid">${DATA.categories.map(c => { const ps = inCat(c.id); const thumb = ps[0] || P[0]; const subTxt = ps.length ? `${ps.length} ${ps.length === 1 ? 'produs' : 'produse'} · de la ${lei(Math.min(...ps.map(p => p.priceRON)))}` : 'În curând'; return `<a class="cat" href="#/produse?cat=${esc(c.id)}"><span class="im">${thumb ? img(thumb) : ''}</span><b>${esc(c.name)}</b><span>${subTxt}</span></a>`; }).join('')}</div>
</div></section>` : ''}

<section class="sec"><div class="wrap">
  <div class="sh"><div><h2>${maxDisc > 0 ? 'Cele mai mari reduceri' : 'Piese recomandate din showroom'}</h2><p>${maxDisc > 0 ? 'Față de prețul nou din Germania.' : 'Disponibile imediat în depozitul nostru.'}</p></div>${P.length ? `<a class="more" href="${maxDisc > 0 ? '#/produse?sort=disc' : '#/produse'}">Vezi toate</a>` : ''}</div>
  ${top.length ? `<div class="grid">${top.map(card).join('')}</div>` : `<div class="empty"><h3>Catalogul este în curs de actualizare</h3><p>Adăugăm piese noi din Germania. Sună-ne la <b>${esc(S.phone)}</b> sau vizitează showroom-ul din ${esc(S.city)}.</p></div>`}
</div></section>

<section class="sec white"><div class="wrap">
  <div class="sh"><div><h2>Știi exact ce cumperi</h2><p>Fiecare produs are una din cele 4 stări. Filtrezi după ea în catalog.</p></div></div>
  <div class="states">${DATA.states.map(s => `<a href="#/produse?st=${s.id}"><span class="st ${s.id}">${s.name}</span><b>${s.short}</b><p>${s.desc}</p><span class="cnt">${P.filter(p => p.state === s.id).length} produse ${I.arrow}</span></a>`).join('')}</div>
</div></section>

<section class="sec"><div class="wrap"><div class="band">
  <div><div class="eyebrow" style="color:var(--gold)">Showroom ${esc(S.city)}</div><h2>Vezi mobila pe viu înainte să o cumperi</h2><p>Toate produsele sunt în depozitul nostru. Sună, programăm vizita și testezi canapeaua înainte să plătești.</p></div>
  <div><div class="ph">${esc(S.phone)}</div><div class="row"><a class="btn red" href="tel:${esc(S.phoneRaw)}">Sună acum</a><a class="btn outl" href="#/contact" style="background:transparent;color:#fff;border-color:#fff">Programează vizita</a></div></div>
</div></div></section>

<section class="sec white" id="faq"><div class="wrap"><div class="sh"><div><h2>Întrebări frecvente</h2></div></div>
  <div class="faq">${DATA.faq.map(([qq, a], i) => `<details class="card" ${i ? '' : 'open'}><summary>${esc(qq)}</summary><div>${esc(a)}</div></details>`).join('')}</div>
</div></section>`;
};

const SORT_OPTS = [
  ['rec', 'Recomandate'],
  ['stock', 'Disponibilitate'],
  ['pa', 'Preț crescător'],
  ['pd', 'Preț descrescător'],
  ['disc', 'Cea mai mare reducere']
];

const COLOR_FAMILIES = [
  { id: 'alb', label: 'Alb', hex: '#FFFFFF', border: true, test: c => (/\balb\b/.test(c) || c.includes('marmorat')) && !c.includes('albastru') },
  { id: 'bej', label: 'Bej & Crem', hex: '#DFD3C3', test: c => /bej|crem|grej|cașmir|casmir|taupe|nisip|șampanie|sampanie/.test(c) },
  { id: 'gri', label: 'Gri & Antracit', hex: '#6E737B', test: c => /\bgri\b|antracit|grafit|beton/.test(c) },
  { id: 'negru', label: 'Negru', hex: '#222225', test: c => /negru|neagr/.test(c) },
  { id: 'maro', label: 'Stejar, Nuc & Maro', hex: '#A47148', test: c => /stejar|nuc|maro|cognac|lemn|natur|wenge/.test(c) },
  { id: 'verde', label: 'Verde', hex: '#556B2F', test: c => /verde/.test(c) },
  { id: 'albastru', label: 'Albastru', hex: '#3B6998', test: c => /albastru|bleumarin|turcoaz/.test(c) },
  { id: 'roz', label: 'Roz & Roșu', hex: '#E8B4B8', test: c => /roz|roșu|rosu|bordeaux|vișiniu/.test(c) }
];

const WIDTH_RANGES = [
  { id: 's', label: 'Sub 100 cm', test: w => w > 0 && w < 100 },
  { id: 'm', label: '100 – 160 cm', test: w => w >= 100 && w <= 160 },
  { id: 'l', label: 'Peste 160 cm', test: w => w > 160 }
];

const PRICE_PRESETS = [
  { id: 'all', label: 'Oricât', min: 0, max: 0 },
  { id: 'u300', label: 'Sub 300 lei', min: 0, max: 300 },
  { id: '300-800', label: '300 – 800 lei', min: 300, max: 800 },
  { id: '800-1500', label: '800 – 1.500 lei', min: 800, max: 1500 },
  { id: '1500-3000', label: '1.500 – 3.000 lei', min: 1500, max: 3000 },
  { id: 'o3000', label: 'Peste 3.000 lei', min: 3000, max: 0 }
];

function parseWidthCm(dims) {
  if (!dims) return 0;
  const m = String(dims).match(/(\d+(?:[.,]\d+)?)/);
  return m ? parseFloat(m[1].replace(',', '.')) : 0;
}

function getColorFamilies(prodColor) {
  const c = String(prodColor || '').toLowerCase();
  if (!c) return [];
  return COLOR_FAMILIES.filter(f => f.test(c)).map(f => f.id);
}

function getMaterialTokens(prodMat) {
  if (!prodMat) return [];
  return String(prodMat).split(/[,\/]+/).map(x => x.trim().toLowerCase()).filter(Boolean);
}

function getAllMaterials() {
  const counts = {};
  for (const p of P) {
    for (const tk of new Set(getMaterialTokens(p.material))) {
      counts[tk] = (counts[tk] || 0) + 1;
    }
  }
  return Object.entries(counts)
    .sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0]))
    .map(([id]) => ({ id, label: cap(id) }));
}

function splitParam(q, key) {
  const raw = q.get(key) || '';
  return raw ? raw.split(',').map(x => x.trim()).filter(Boolean) : [];
}

function readCatalogQuery(q) {
  const cats = splitParam(q, 'cat');
  const sts = splitParam(q, 'st');
  const cols = splitParam(q, 'col');
  const mats = splitParam(q, 'mat');
  const lats = splitParam(q, 'lat');
  const s = (q.get('s') || '').trim();
  const min = Math.max(0, Number(q.get('min') || 0) || 0);
  const max = Math.max(0, Number(q.get('max') || 0) || 0);
  const sort = SORT_OPTS.some(([k]) => k === q.get('sort')) ? q.get('sort') : 'rec';
  return { cats, sts, cols, mats, lats, s, min, max, sort };
}

function matchesFilters(p, f, omitKey) {
  if (omitKey !== 's' && f.s) {
    const q = f.s.toLowerCase();
    const hay = ((p.name || '') + ' ' + (p.material || '') + ' ' + (p.color || '') + ' ' + (p.dims || '') + ' ' + catOf(p).name).toLowerCase();
    if (!hay.includes(q)) return false;
  }
  if (omitKey !== 'cat' && f.cats.length && !f.cats.includes(p.cat)) return false;
  if (omitKey !== 'st' && f.sts.length && !f.sts.includes(p.state)) return false;
  if (omitKey !== 'price') {
    if (f.min && p.priceRON < f.min) return false;
    if (f.max && p.priceRON > f.max) return false;
  }
  if (omitKey !== 'col' && f.cols.length) {
    const pCols = getColorFamilies(p.color);
    if (!f.cols.some(id => pCols.includes(id))) return false;
  }
  if (omitKey !== 'mat' && f.mats.length) {
    const pMats = getMaterialTokens(p.material);
    if (!f.mats.some(m => pMats.includes(m) || (p.material || '').toLowerCase().includes(m))) return false;
  }
  if (omitKey !== 'lat' && f.lats.length) {
    const w = parseWidthCm(p.dims);
    if (!w || !f.lats.some(id => { const r = byId(WIDTH_RANGES, id); return r && r.test(w); })) return false;
  }
  return true;
}

function runCatalogFilter(q) {
  const f = readCatalogQuery(q);
  const list = P.filter(p => matchesFilters(p, f, null));
  const catOrd = id => { const i = DATA.categories.findIndex(c => c.id === id); return i === -1 ? 999 : i; };
  const sorts = {
    rec: (a, b) => (Number(!!b.featured) - Number(!!a.featured)) || (Number(!!a.reserved) - Number(!!b.reserved)) || (catOrd(a.cat) - catOrd(b.cat)) || b.disc - a.disc,
    disc: (a, b) => (Number(!!a.reserved) - Number(!!b.reserved)) || b.disc - a.disc || a.priceRON - b.priceRON,
    pa: (a, b) => a.priceRON - b.priceRON,
    pd: (a, b) => b.priceRON - a.priceRON,
    stock: (a, b) => (Number(!!a.reserved) - Number(!!b.reserved)) || (b.stock || 0) - (a.stock || 0) || b.disc - a.disc
  };
  list.sort(sorts[f.sort] || sorts.rec);
  const activeCount = f.cats.length + f.sts.length + f.cols.length + f.mats.length + f.lats.length + (f.s ? 1 : 0) + (f.min || f.max ? 1 : 0);
  return { f, list, activeCount };
}

let FILTER_UI = { open: false, sections: {} };

function updateCatalogUrl(mutator) {
  const cur = parse();
  const q = new URLSearchParams(cur.q.toString());
  mutator(q);
  const str = q.toString();
  go(`#/produse${str ? '?' + str : ''}`);
}

function toggleFilterVal(key, val) {
  updateCatalogUrl(q => {
    const arr = splitParam(q, key);
    const idx = arr.indexOf(val);
    if (idx >= 0) arr.splice(idx, 1);
    else arr.push(val);
    if (arr.length) q.set(key, arr.join(','));
    else q.delete(key);
  });
}

function setFilterSingleVal(key, val) {
  updateCatalogUrl(q => {
    if (!val) q.delete(key);
    else q.set(key, val);
  });
}

function setFilterPricePreset(min, max) {
  updateCatalogUrl(q => {
    if (min > 0) q.set('min', String(min)); else q.delete('min');
    if (max > 0) q.set('max', String(max)); else q.delete('max');
  });
}

function applyFilterCustomPrice() {
  const minEl = document.getElementById('fdr-min');
  const maxEl = document.getElementById('fdr-max');
  const min = Math.max(0, Number(minEl ? minEl.value : 0) || 0);
  const max = Math.max(0, Number(maxEl ? maxEl.value : 0) || 0);
  setFilterPricePreset(min, max && min && max < min ? min : max);
}

function resetAllFilters() {
  updateCatalogUrl(q => {
    const sort = q.get('sort');
    Array.from(q.keys()).forEach(k => q.delete(k));
    if (sort && sort !== 'rec') q.set('sort', sort);
  });
}

function toggleDrawerSection(secKey) {
  FILTER_UI.sections[secKey] = !FILTER_UI.sections[secKey];
  renderFilterDrawerContent();
}

function renderFilterDrawerContent() {
  const panel = document.getElementById('mx-filter-panel');
  if (!panel) return;
  const bodyEl = panel.querySelector('.fdr-body');
  const prevScroll = bodyEl ? bodyEl.scrollTop : 0;

  const { page, q } = parse();
  const activeQ = page === 'produse' ? q : new URLSearchParams();
  const { f, list, activeCount } = runCatalogFilter(activeQ);
  const sortLabel = (SORT_OPTS.find(([k]) => k === f.sort) || SORT_OPTS[0])[1];

  const countFor = (secKey, predicate) => P.filter(p => matchesFilters(p, f, secKey) && predicate(p)).length;

  const priceSub = (f.min || f.max)
    ? (f.min && f.max ? `${lei(f.min)} – ${lei(f.max)}` : f.min ? `de la ${lei(f.min)}` : `sub ${lei(f.max)}`)
    : '';

  const secHtml = (key, title, subtitle, innerHtml) => {
    const isOpen = !!FILTER_UI.sections[key];
    return `<div class="fdr-sec ${isOpen ? 'open' : ''}">
      <button type="button" class="fdr-trig" aria-expanded="${isOpen}" onclick="toggleDrawerSection('${key}')">
        <span class="fdr-twrap"><b>${esc(title)}</b>${subtitle ? `<small>${esc(subtitle)}</small>` : ''}</span>
        <span class="fdr-chv">${I.chev}</span>
      </button>
      ${isOpen ? `<div class="fdr-opts">${innerHtml}</div>` : ''}
    </div>`;
  };

  const radioRow = (label, isOn, onclickJs, extraHtml, cnt) =>
    `<button type="button" class="fdr-opt ${isOn ? 'on' : ''}" onclick="${onclickJs}">
      <span class="fdr-rad"><i></i></span>
      ${extraHtml || ''}
      <span class="fdr-lbl">${esc(label)}</span>
      ${cnt != null ? `<em>${cnt}</em>` : ''}
    </button>`;

  const checkRow = (label, isOn, onclickJs, extraHtml, cnt) =>
    `<button type="button" class="fdr-opt ${isOn ? 'on' : ''}" onclick="${onclickJs}">
      <span class="fdr-chk">${isOn ? I.check : ''}</span>
      ${extraHtml || ''}
      <span class="fdr-lbl">${esc(label)}</span>
      ${cnt != null ? `<em>${cnt}</em>` : ''}
    </button>`;

  const sortInner = SORT_OPTS.map(([k, lbl]) =>
    radioRow(lbl, f.sort === k, `setFilterSingleVal('sort','${k === 'rec' ? '' : k}')`)
  ).join('');

  const catSub = f.cats.map(id => catOf({ cat: id }).name).join(', ');
  const catInner = DATA.categories.map(c => {
    const cnt = countFor('cat', p => p.cat === c.id);
    const on = f.cats.includes(c.id);
    return (cnt > 0 || on) ? checkRow(c.name, on, `toggleFilterVal('cat','${esc(c.id)}')`, '', cnt) : '';
  }).join('');

  const stSub = f.sts.map(id => stOf({ state: id }).name).join(', ');
  const stInner = DATA.states.map(x => {
    const cnt = countFor('st', p => p.state === x.id);
    const on = f.sts.includes(x.id);
    return (cnt > 0 || on) ? checkRow(x.name, on, `toggleFilterVal('st','${esc(x.id)}')`, `<span class="fdr-st-dot st-${esc(x.id)}"></span>`, cnt) : '';
  }).join('');

  const priceInner = PRICE_PRESETS.map(pr => {
    const isOn = f.min === pr.min && f.max === pr.max;
    const cnt = pr.id === 'all' ? null : countFor('price', p => (!pr.min || p.priceRON >= pr.min) && (!pr.max || p.priceRON <= pr.max));
    return radioRow(pr.label, isOn, `setFilterPricePreset(${pr.min},${pr.max})`, '', cnt);
  }).join('') + `<div class="fdr-range">
    <input type="number" id="fdr-min" min="0" step="50" placeholder="De la (lei)" value="${f.min || ''}" onkeydown="if(event.key==='Enter'){event.preventDefault();applyFilterCustomPrice()}">
    <span>–</span>
    <input type="number" id="fdr-max" min="0" step="50" placeholder="Până la" value="${f.max || ''}" onkeydown="if(event.key==='Enter'){event.preventDefault();applyFilterCustomPrice()}">
    <button type="button" onclick="applyFilterCustomPrice()">OK</button>
  </div>`;

  const colSub = f.cols.map(id => (byId(COLOR_FAMILIES, id) || {}).label).filter(Boolean).join(', ');
  const colInner = COLOR_FAMILIES.map(cf => {
    const cnt = countFor('col', p => getColorFamilies(p.color).includes(cf.id));
    const on = f.cols.includes(cf.id);
    const dot = `<span class="fdr-cdot" style="background:${cf.hex}${cf.border ? ';border-color:#BDBDBD' : ''}"></span>`;
    return (cnt > 0 || on) ? checkRow(cf.label, on, `toggleFilterVal('col','${cf.id}')`, dot, cnt) : '';
  }).join('');

  const matsList = getAllMaterials();
  const matSub = f.mats.map(cap).join(', ');
  const matInner = matsList.map(m => {
    const cnt = countFor('mat', p => getMaterialTokens(p.material).includes(m.id));
    const on = f.mats.includes(m.id);
    return (cnt > 0 || on) ? checkRow(m.label, on, `toggleFilterVal('mat','${esc(m.id)}')`, '', cnt) : '';
  }).join('');

  const hasWidthData = P.some(p => parseWidthCm(p.dims) > 0);
  const latSub = f.lats.map(id => (byId(WIDTH_RANGES, id) || {}).label).filter(Boolean).join(', ');
  const latInner = WIDTH_RANGES.map(wr => {
    const cnt = countFor('lat', p => { const w = parseWidthCm(p.dims); return w > 0 && wr.test(w); });
    const on = f.lats.includes(wr.id);
    return (cnt > 0 || on) ? checkRow(wr.label, on, `toggleFilterVal('lat','${wr.id}')`, '', cnt) : '';
  }).join('');

  panel.innerHTML = `
    <div class="fdr-head">
      <h3>Filtru pentru</h3>
      <button type="button" class="fdr-x" onclick="closeFilterDrawer()" aria-label="Închide">${I.close}</button>
    </div>
    <div class="fdr-body">
      ${secHtml('sort', 'Sortare', sortLabel, sortInner)}
      ${catInner ? secHtml('cat', 'Tip produs', catSub, catInner) : ''}
      ${stInner ? secHtml('st', 'Stare', stSub, stInner) : ''}
      ${secHtml('price', 'Preț', priceSub, priceInner)}
      ${colInner ? secHtml('col', 'Culoare', colSub, colInner) : ''}
      ${hasWidthData && latInner ? secHtml('lat', 'Lățime', latSub, latInner) : ''}
      ${matInner ? secHtml('mat', 'Material', matSub, matInner) : ''}
    </div>
    <div class="fdr-foot">
      <div class="fdr-meta-row">
        <span><b>${list.length}</b> ${list.length === 1 ? 'articol' : 'articole'}</span>
        ${activeCount ? `<button type="button" class="fdr-reset" onclick="resetAllFilters()">Resetează filtrele (${activeCount})</button>` : ''}
      </div>
      <button type="button" class="fdr-close-btn" onclick="closeFilterDrawer()">Închide</button>
    </div>`;

  const newBody = panel.querySelector('.fdr-body');
  if (newBody && prevScroll > 0) newBody.scrollTop = prevScroll;
}

function openFilterDrawer(mode) {
  let root = document.getElementById('mx-filter-drawer');
  if (!root) {
    root = document.createElement('div');
    root.id = 'mx-filter-drawer';
    root.className = 'fdr-backdrop';
    root.innerHTML = '<div class="fdr-panel" id="mx-filter-panel" role="dialog" aria-modal="true" aria-label="Filtru pentru"></div>';
    root.addEventListener('click', e => { if (e.target === root) closeFilterDrawer(); });
    document.body.appendChild(root);
  }
  FILTER_UI.open = true;
  if (mode === 'sort') {
    FILTER_UI.sections = { sort: true };
  } else {
    FILTER_UI.sections = {};
  }
  renderFilterDrawerContent();
  root.classList.add('open');
  document.body.classList.add('has-filter-drawer');
  document.body.style.overflow = 'hidden';
}

function closeFilterDrawer() {
  FILTER_UI.open = false;
  const root = document.getElementById('mx-filter-drawer');
  if (root) root.classList.remove('open');
  document.body.classList.remove('has-filter-drawer');
  document.body.style.overflow = '';
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    if (LIGHTBOX_STATE.open) { closeImgLightbox(); return; }
    if (FILTER_UI.open) { closeFilterDrawer(); return; }
    const rm = document.getElementById('mx-reserve-modal');
    if (rm && rm.style.display === 'flex') closeReserveModal();
  } else if (LIGHTBOX_STATE.open && e.key === 'ArrowLeft') {
    stepLightbox(-1);
  } else if (LIGHTBOX_STATE.open && e.key === 'ArrowRight') {
    stepLightbox(1);
  }
});

V.produse = (q) => {
  const { f, list, activeCount } = runCatalogFilter(q);
  const chips = [
    ...f.cats.map(id => ['cat', id, esc(catOf({ cat: id }).name)]),
    ...f.sts.map(id => ['st', id, esc(stOf({ state: id }).name)]),
    ...(f.s ? [['s', '', `„${esc(f.s)}”`]] : []),
    ...((f.min || f.max) ? [['price', '', f.min && f.max ? `${lei(f.min)} – ${lei(f.max)}` : f.min ? `de la ${lei(f.min)}` : `sub ${lei(f.max)}`]] : []),
    ...f.cols.map(id => ['col', id, esc((byId(COLOR_FAMILIES, id) || {}).label || id)]),
    ...f.lats.map(id => ['lat', id, 'Lățime: ' + esc((byId(WIDTH_RANGES, id) || {}).label || id)]),
    ...f.mats.map(id => ['mat', id, cap(id)])
  ];

  const singleCat = f.cats.length === 1 ? catOf({ cat: f.cats[0] }).name : '';
  const title = singleCat ? esc(singleCat) : f.s ? `Rezultate: „${esc(f.s)}”` : f.sort === 'disc' ? 'Reduceri' : 'Toate produsele';
  const maxD = list.length ? Math.max(...list.map(p => p.disc)) : 0;

  return head(title, `${list.length} produse${maxD > 0 ? ` · reduceri de până la −${maxD}%` : ''}`, [['#/produse', 'Produse'], ...(singleCat ? [[null, esc(singleCat)]] : [])]) + `
  <div class="wrap shop-full">
    <div class="fbar">
      <div class="fbar-btns" role="group" aria-label="Filtrare și ordonare">
        <button type="button" class="fbar-btn ${activeCount ? 'has' : ''}" onclick="openFilterDrawer('all')">
          <span>Toate Filtrele${activeCount ? ` (${activeCount})` : ''}</span>
          ${I.sliders}
        </button>
        <button type="button" class="fbar-btn ${f.sort !== 'rec' ? 'has' : ''}" onclick="openFilterDrawer('sort')">
          <span>Ordonare</span>
          ${I.sort}
        </button>
      </div>
      <div class="fbar-cnt">${list.length.toLocaleString('ro-RO')} art.</div>
    </div>
    ${chips.length ? `<div class="chips">${chips.map(([k, val, lbl]) => {
      const fn = k === 'price' ? 'setFilterPricePreset(0,0)' : k === 's' ? "setFilterSingleVal('s','')" : `toggleFilterVal('${k}','${esc(val)}')`;
      return `<button type="button" onclick="${fn}">${lbl} ✕</button>`;
    }).join('')}<button type="button" class="clr" onclick="resetAllFilters()">Șterge filtrele</button></div>` : ''}
    ${list.length ? `<div class="grid">${list.map(card).join('')}</div>` : `<div class="empty"><h3>Niciun produs pentru filtrele alese</h3><p>Scoate un filtru sau sună-ne: poate avem piesa în depozit, încă nefotografiată.</p><button type="button" class="btn ink sm" onclick="resetAllFilters()">Șterge filtrele</button></div>`}
  </div>`;
};

function getColorHex(colStr) {
  const c = (colStr || '').toLowerCase();
  if (c.includes('verde')) return '#556B2F';
  if (c.includes('maro') || c.includes('cognac') || c.includes('nuc')) return '#6E473B';
  if (c.includes('stejar') || c.includes('lemn') || c.includes('natur')) return '#C89D66';
  if (c.includes('gri') || c.includes('antracit')) return '#6E737B';
  if (c.includes('bej') || c.includes('crem') || c.includes('șampanie')) return '#DFD3C3';
  if (c.includes('negru')) return '#222225';
  if (c.includes('roz')) return '#E8B4B8';
  if (c.includes('galben') || c.includes('muștar')) return '#D9A026';
  if (c.includes('albastru')) return '#3B6998';
  return '#F4F3EF';
}

function getCleanProdUrl(prodId) {
  const home = (window.MAXMOBILA_CONFIG && window.MAXMOBILA_CONFIG.homeUrl) ? window.MAXMOBILA_CONFIG.homeUrl.replace(/\/$/, '') : location.origin;
  return `${home}/produs/${prodId}`;
}

function getWhatsAppLink(p) {
  const waNum = (S.phoneRaw || S.phone || '').replace(/\D/g, '') || '40700000000';
  const url = getCleanProdUrl(p.id);
  const st = stOf(p);
  const stTxt = st.short ? `${st.name} (${st.short})` : st.name;
  const code = fmtCode(p.id);
  const text = p.reserved
    ? `Bună ziua! Am văzut pe site piesa marcată ca REZERVATĂ:
🛋️ *${p.name || 'Produs'}*
🏷️ Cod: ${code}
💰 Preț: ${lei(p.priceRON || 0)}
🔗 Link: ${url}

Mai este vreo șansă să revină în stoc sau aveți o piesă similară în depozitul din ${S.city || 'Satu Mare'}?`
    : `Bună ziua! Vreau să rezerv piesa de pe site:
🛋️ *${p.name || 'Produs'}*
🏷️ Cod: ${code}
💰 Preț: ${lei(p.priceRON || 0)}${p.disc > 0 ? ` (Reducere −${p.disc}%)` : ''}
📍 Stare: ${stTxt}
🔗 Link: ${url}

Când pot veni să o văd în depozitul din ${S.city || 'Satu Mare'}?`;
  return `https://wa.me/${waNum}?text=${encodeURIComponent(text)}`;
}

function getShareWhatsAppLink(p) {
  const url = getCleanProdUrl(p.id);
  const wasTxt = p.newRON > p.priceRON ? ` (Redus de la ${lei(p.newRON)})` : '';
  const text = `Uită-te la piesa asta de mobilă din Germania:
🛋️ *${p.name}*
💰 Preț outlet: ${lei(p.priceRON)}${wasTxt}
📍 Showroom ${S.city}
${url}`;
  return `https://api.whatsapp.com/send?text=${encodeURIComponent(text)}`;
}

function getShareFacebookLink(p) {
  const url = getCleanProdUrl(p.id);
  return `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
}

function copyProdLink(prodId) {
  const url = getCleanProdUrl(prodId);
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url).then(() => {
      toast('✓ Link-ul a fost copiat! Îl poți trimite pe WhatsApp sau Facebook.');
    }).catch(() => {
      prompt('Copiază link-ul:', url);
    });
  } else {
    prompt('Copiază link-ul:', url);
  }
}

function openReserveModal(prodId) {
  const p = byId(P, prodId);
  if (!p) return;
  if (p.reserved) {
    toast('Această piesă este deja rezervată în showroom.');
    return;
  }
  let modal = document.getElementById('mx-reserve-modal');
  if (!modal) {
    modal = document.createElement('div');
    modal.id = 'mx-reserve-modal';
    modal.className = 'mx-modal-backdrop';
    document.body.appendChild(modal);
  }

  modal.innerHTML = `
    <div class="mx-modal-card">
      <button type="button" class="mx-modal-close" onclick="closeReserveModal()" aria-label="Închide">✕</button>
      <div id="mx-reserve-box">
        <div class="mx-modal-head">
          <div class="mx-modal-badge">📍 Depozit & Showroom ${esc(S.city)}</div>
          <h2>Rezervă piesa gratuit (48 ore)</h2>
          <p>Nu plătești nimic acum. Piesa este păstrată pentru tine la depozit, vii să o testezi pe viu și plătești doar când o ridici.</p>
        </div>

        <div class="mx-modal-prod">
          <div class="mx-mp-img">${img(p)}</div>
          <div class="mx-mp-info">
            <b>${esc(p.name)}</b>
            <div class="mx-mp-meta">${meta(p) ? meta(p) + ' · ' : ''}${stBadge(p)}</div>
            <div class="mx-mp-price">${lei(p.priceRON)}${p.newRON > p.priceRON ? ` <s>${lei(p.newRON)}</s>` : ''}</div>
          </div>
        </div>

        <form class="mx-reserve-form" onsubmit="submitReservation(event, '${p.id}')">
          <div class="frm-group">
            <label for="res-nume">Numele și prenumele tău <i>*</i></label>
            <input type="text" id="res-nume" required class="inp" placeholder="Ex: Vasile Pop" autofocus>
          </div>

          <div class="frm-group">
            <label for="res-tel">Număr de telefon (te sunăm scurt să confirmăm) <i>*</i></label>
            <input type="tel" id="res-tel" required class="inp" placeholder="07xx xxx xxx">
          </div>

          <div class="frm-group">
            <label for="res-cand">Când estimezi că poți ajunge la depozit?</label>
            <select id="res-cand" class="inp">
              <option value="Azi">Azi (sunt în zonă)</option>
              <option value="Mâine" selected>Mâine</option>
              <option value="În weekend (Sâmbătă 9–14)">În weekend (Sâmbătă 9–14)</option>
              <option value="Săptămâna viitoare">Săptămâna viitoare</option>
              <option value="Vreau mai întâi să vorbim la telefon">Vreau mai întâi să vorbim la telefon</option>
            </select>
          </div>

          <div class="frm-group">
            <label for="res-obs">Ai vreo întrebare sau mențiune? (opțional)</label>
            <input type="text" id="res-obs" class="inp" placeholder="Ex: aș dori să văd și lada de depozitare">
          </div>

          <button type="submit" class="btn-reserve-submit">
            ✓ Confirmă Rezervarea Gratuită
          </button>

          <div class="mx-form-trust">
            🛡️ Fără plată online · Plată numerar sau card la fața locului · Depozit în ${S.city}
          </div>
        </form>
      </div>
    </div>
  `;
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

function closeReserveModal() {
  const modal = document.getElementById('mx-reserve-modal');
  if (modal) modal.style.display = 'none';
  document.body.style.overflow = '';
}

function submitReservation(e, prodId) {
  e.preventDefault();
  const p = byId(P, prodId);
  const nume = (document.getElementById('res-nume')?.value || '').trim();
  const tel = (document.getElementById('res-tel')?.value || '').trim();
  const cand = document.getElementById('res-cand')?.value || 'Mâine';
  const obs = (document.getElementById('res-obs')?.value || '').trim();

  if (!nume || !tel) {
    alert('Te rugăm să completezi numele și numărul de telefon.');
    return;
  }

  const resId = 'REZ-' + (31000 + Math.floor(Math.random() * 8999));
  const resData = {
    id: resId,
    prodId: p ? p.id : prodId,
    prodName: p ? p.name : 'Produs',
    priceRON: p ? p.priceRON : 0,
    nume: nume,
    tel: tel,
    cand: cand,
    obs: obs
  };

  if (window.MAXMOBILA_AJAX_URL) {
    const fd = new FormData();
    fd.append('action', 'maxmobila_submit_reservation');
    fd.append('nonce', window.MAXMOBILA_NONCE || '');
    fd.append('res_json', JSON.stringify(resData));
    fetch(window.MAXMOBILA_AJAX_URL, { method: 'POST', body: fd }).catch(err => console.log('Notice:', err));
  }

  const waNum = (S.phoneRaw || S.phone || '').replace(/\D/g, '') || '40700000000';
  const waConfirmText = `Bună ziua! Am rezervat piesa ${p ? p.name : ''} pe site (Cod rezervare: ${resId}).
Nume: ${nume}
Telefon: ${tel}
Estimare vizită: ${cand}
Puteți să-mi confirmați adresa exactă a depozitului?`;
  const waConfirmUrl = `https://wa.me/${waNum}?text=${encodeURIComponent(waConfirmText)}`;

  const box = document.getElementById('mx-reserve-box');
  if (box) {
    box.innerHTML = `
      <div class="mx-res-success">
        <div class="mx-success-ic">✓</div>
        <div class="mx-modal-badge" style="background:var(--okbg);color:var(--ok)">Rezervare Confirmată: ${resId}</div>
        <h2>Mulțumim, ${esc(nume.split(' ')[0])}!</h2>
        <p class="mx-lead-text">
          Piesa <b>${esc(p ? p.name : 'Mobilier')}</b> este rezervată pentru tine timp de <b>48 de ore</b> în depozitul din <b>${S.city}</b>.
        </p>

        <div class="mx-next-steps">
          <div class="step-row">
            <span class="step-num">1</span>
            <div><b>Te sunăm scurt:</b> În maxim 30–60 minute confirmăm telefonic vizita ta la numărul <b>${esc(tel)}</b>.</div>
          </div>
          <div class="step-row">
            <span class="step-num">2</span>
            <div><b>Vii la showroom:</b> Testezi confortul, verifici starea piesei și plătești doar dacă îți place.</div>
          </div>
          <div class="step-row">
            <span class="step-num">3</span>
            <div><b>Adresă & program:</b> ${S.address} · Luni–Vineri 9–18, Sâmbătă 9–14.</div>
          </div>
        </div>

        <div class="mx-success-actions">
          <a href="${waConfirmUrl}" target="_blank" rel="noopener" class="btn-whatsapp-main">
            ${I.whatsapp} <span>Trimite confirmarea pe WhatsApp</span>
          </a>
          <a href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(S.address + ' ' + S.city)}" target="_blank" rel="noopener" class="btn outl block">
            ${I.pin} <span>Deschide adresa depozitului în Google Maps</span>
          </a>
          <button type="button" class="btn ink block" onclick="closeReserveModal()">
            Gata, am înțeles
          </button>
        </div>
      </div>
    `;
  }
}

let LIGHTBOX_STATE = { open: false, imgs: [], idx: 0, alt: '' };

function updateLightboxDom() {
  const lb = document.getElementById('mx-lightbox');
  if (!lb || !LIGHTBOX_STATE.imgs.length) return;
  const total = LIGHTBOX_STATE.imgs.length;
  const idx = ((LIGHTBOX_STATE.idx % total) + total) % total;
  LIGHTBOX_STATE.idx = idx;
  const imgEl = lb.querySelector('.mxlb-img');
  if (imgEl) {
    imgEl.src = LIGHTBOX_STATE.imgs[idx];
    imgEl.alt = LIGHTBOX_STATE.alt || 'Imagine produs';
  }
  const cntEl = lb.querySelector('.mxlb-cnt');
  if (cntEl) {
    cntEl.textContent = total > 1 ? `${idx + 1} / ${total}` : '';
  }
}

function openImgLightbox(startIdx) {
  if (!LIGHTBOX_STATE.imgs.length) return;
  if (typeof startIdx === 'number' && startIdx >= 0) {
    LIGHTBOX_STATE.idx = startIdx;
  }
  let lb = document.getElementById('mx-lightbox');
  if (!lb) {
    lb = document.createElement('div');
    lb.id = 'mx-lightbox';
    lb.className = 'mxlb-backdrop';
    lb.addEventListener('click', e => {
      if (e.target === lb || e.target.classList.contains('mxlb-stage')) closeImgLightbox();
    });
    document.body.appendChild(lb);
  }
  const hasMulti = LIGHTBOX_STATE.imgs.length > 1;
  lb.innerHTML = `
    <div class="mxlb-top">
      <span class="mxlb-cnt">${hasMulti ? `${LIGHTBOX_STATE.idx + 1} / ${LIGHTBOX_STATE.imgs.length}` : ''}</span>
      <button type="button" class="mxlb-close" onclick="closeImgLightbox()" aria-label="Închide imaginea">${I.close}</button>
    </div>
    ${hasMulti ? `<button type="button" class="mxlb-nav prev" onclick="stepLightbox(-1)" aria-label="Imaginea anterioară">‹</button>` : ''}
    <div class="mxlb-stage">
      <img class="mxlb-img" src="${esc(LIGHTBOX_STATE.imgs[LIGHTBOX_STATE.idx])}" alt="${esc(LIGHTBOX_STATE.alt)}">
    </div>
    ${hasMulti ? `<button type="button" class="mxlb-nav next" onclick="stepLightbox(1)" aria-label="Imaginea următoare">›</button>` : ''}
  `;
  LIGHTBOX_STATE.open = true;
  lb.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function stepLightbox(delta) {
  if (!LIGHTBOX_STATE.imgs.length) return;
  LIGHTBOX_STATE.idx = (LIGHTBOX_STATE.idx + delta + LIGHTBOX_STATE.imgs.length) % LIGHTBOX_STATE.imgs.length;
  updateLightboxDom();
  const stage = document.getElementById('gal-stage');
  if (stage) {
    const stageImg = stage.querySelector('img');
    if (stageImg) stageImg.src = LIGHTBOX_STATE.imgs[LIGHTBOX_STATE.idx];
  }
  document.querySelectorAll('.pd-thumb').forEach((b, i) => b.classList.toggle('on', i === LIGHTBOX_STATE.idx));
}

function closeImgLightbox() {
  LIGHTBOX_STATE.open = false;
  const lb = document.getElementById('mx-lightbox');
  if (lb) lb.classList.remove('open');
  document.body.style.overflow = '';
}

function selectProdImg(idx, btnEl) {
  if (!LIGHTBOX_STATE.imgs[idx]) return;
  LIGHTBOX_STATE.idx = idx;
  const stage = document.getElementById('gal-stage');
  if (stage) {
    const stageImg = stage.querySelector('img');
    if (stageImg) stageImg.src = LIGHTBOX_STATE.imgs[idx];
  }
  if (btnEl && btnEl.parentElement) {
    btnEl.parentElement.querySelectorAll('.pd-thumb').forEach(b => b.classList.remove('on'));
    btnEl.classList.add('on');
  }
}

V.produs = (id) => {
  const p = byId(P, id); if (!p) return V.nf('Produsul nu mai este disponibil. Piesele din outlet sunt unice și se pot vinde rapid.');
  RECENT_IDS = [p.id, ...RECENT_IDS.filter(x => x !== p.id)].slice(0, 8);
  try { localStorage.setItem('mx_recent', JSON.stringify(RECENT_IDS)); } catch(e) {}

  const s = stOf(p);
  const catName = catOf(p).name;
  const isFav = !!FAV_IDS[p.id];
  const code = fmtCode(p.id);
  const save = Math.max(0, (p.newRON || 0) - (p.priceRON || 0));
  const phone = S.phone || '';
  const phoneRaw = S.phoneRaw || S.phone || '';

  let related = inCat(p.cat).filter(x => x.id !== p.id);
  if (related.length < 4) related = related.concat(P.filter(x => x.cat !== p.cat && x.id !== p.id).sort((a, b) => b.disc - a.disc)).slice(0, 4);
  else related = related.slice(0, 4);

  const mainUrl = imgUrl(p);
  const extraGallery = Array.isArray(p.gallery) ? p.gallery.filter(u => u && u !== mainUrl) : [];
  const galleryImgs = [mainUrl, ...extraGallery].filter(Boolean);
  const hasRealGallery = galleryImgs.length > 1;
  LIGHTBOX_STATE = { open: false, imgs: galleryImgs, idx: 0, alt: p.name || '' };

  const specs = [
    ['Dimensiuni', p.dims],
    ['Material', p.material],
    ['Culoare', p.color],
    ['Stare', s.name ? s.name + (s.short ? ' — ' + s.short : '') : ''],
    ['Categorie', catName],
    ['Garanție', S.warrantyYears ? S.warrantyYears + ' ani' : ''],
    ['Cod produs', code]
  ].filter(([, v]) => v !== undefined && v !== null && String(v).trim() !== '');

  const montaj = (DATA.services && DATA.services[0]) ? DATA.services[0] : null;
  const thumbsHtml = hasRealGallery
    ? `<div class="pd-thumbs" role="tablist" aria-label="Imagini produs">
        ${galleryImgs.map((u, i) => `<button type="button" class="pd-thumb ${i ? '' : 'on'}" onclick="selectProdImg(${i},this)" aria-label="Imagine ${i + 1}"><img src="${esc(u)}" alt="${esc(p.name)} — foto ${i + 1}" loading="lazy"></button>`).join('')}
      </div>`
    : '';

  const stageBadge = p.reserved
    ? '<span class="pd-off rsv">REZERVAT</span>'
    : (p.disc > 0 ? `<span class="pd-off">−${p.disc}%</span>` : '');

  const stockLine = p.reserved
    ? `<div class="pd-stock rsv"><i></i>Piesă rezervată momentan în showroom-ul din ${esc(S.city)}</div>`
    : `<div class="pd-stock ${p.stock <= 1 ? 'low' : ''}"><i></i>${p.stock <= 0 ? 'Indisponibil momentan' : p.stock === 1 ? 'Ultima bucată disponibilă' : `${p.stock} bucăți disponibile`} în showroom-ul din ${esc(S.city)}</div>`;

  return `<div class="pd">
  <div class="wrap">
    <nav class="pd-crumb" aria-label="Breadcrumb">
      <a href="#/acasa">Acasă</a><span>/</span><a href="#/produse?cat=${esc(p.cat)}">${esc(catName)}</a><span>/</span><b>${esc(p.name)}</b>
    </nav>

    <div class="pd-grid">
      <!-- Galerie -->
      <div class="pd-gal">
        <div class="pd-stage" id="gal-stage" onclick="openImgLightbox()">
          ${stageBadge}
          <button type="button" class="pd-fav ${isFav ? 'on' : ''}" onclick="event.stopPropagation();toggleFav('${esc(p.id)}', this)" aria-label="Salvează la favorite">${isFav ? '♥' : '♡'}</button>
          ${img(p)}
          <button type="button" class="pd-zoom-btn" onclick="event.stopPropagation();openImgLightbox()" aria-label="Mărește imaginea">${I.zoom}<span>Mărește</span></button>
        </div>
        ${thumbsHtml}
        <p class="pd-note">Fotografii reale din depozitul nostru din ${esc(S.city)}. Click pe poză pentru mărire.</p>
      </div>

      <!-- Informații -->
      <div class="pd-info">
        <div class="pd-eyebrow">${esc(catName)} · Colecție Germania</div>
        <h1>${esc(p.name)}</h1>
        ${meta(p) ? `<div class="pd-meta">${meta(p)}</div>` : ''}

        <div class="pd-price">
          <span class="pd-now num">${lei(p.priceRON)}</span>
          ${save > 0 ? `<span class="pd-was">Preț nou în Germania <s>${lei(p.newRON)}</s></span>` : ''}
        </div>
        ${save > 0 ? `<div class="pd-save">Economisești ${lei(save)}</div>` : ''}

        <div class="pd-state ${esc(p.state)}">
          ${stBadge(p)}
          <span>${esc(s.desc || s.short || '')}</span>
          ${p.defect ? `<span class="pd-defect">Detaliu estetic: ${esc(p.defect)}</span>` : ''}
        </div>

        ${stockLine}

        <div class="pd-actions">
          ${p.reserved ? `
            <button type="button" class="pd-btn reserved" disabled>
              ${I.calendar}<span>Rezervat momentan în showroom</span>
            </button>
            <a class="pd-btn wa" href="${getWhatsAppLink(p)}" target="_blank" rel="noopener">
              ${I.whatsapp}<span>Întreabă pe WhatsApp (piese similare)</span>
            </a>
          ` : `
            <button type="button" class="pd-btn primary" onclick="openReserveModal('${esc(p.id)}')">
              ${I.calendar}<span>Rezervă gratuit în magazin</span>
            </button>
            <a class="pd-btn wa" href="${getWhatsAppLink(p)}" target="_blank" rel="noopener">
              ${I.whatsapp}<span>Scrie-ne pe WhatsApp</span>
            </a>
          `}
          ${phone ? `<a class="pd-call" href="tel:${esc(phoneRaw)}">${I.phone}<span>Sau sună: <b>${esc(phone)}</b></span></a>` : ''}
        </div>
        <p class="pd-reassure">${p.reserved ? 'Această piesă este păstrată momentan pentru o vizită în showroom. Scrie-ne pe WhatsApp dacă dorești să te anunțăm în caz că revine în stoc sau să-ți trimitem poze cu piese similare.' : 'Nu plătești nimic acum. Păstrăm piesa 48 de ore, vii s-o vezi și plătești la ridicare.'}</p>

        <div class="pd-share">
          <span>Trimite cuiva</span>
          <a href="${getShareWhatsAppLink(p)}" target="_blank" rel="noopener" aria-label="Trimite pe WhatsApp" title="WhatsApp">${I.whatsapp}</a>
          <a href="${getShareFacebookLink(p)}" target="_blank" rel="noopener" aria-label="Distribuie pe Facebook" title="Facebook"><svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.07C24 5.45 18.63.07 12 .07S0 5.45 0 12.07c0 5.99 4.39 10.95 10.13 11.85v-8.38H7.08v-3.47h3.05V9.43c0-3.01 1.79-4.67 4.53-4.67 1.31 0 2.69.24 2.69.24v2.95h-1.51c-1.49 0-1.96.93-1.96 1.87v2.25h3.33l-.53 3.47h-2.8v8.38C19.61 23.03 24 18.06 24 12.07z"/></svg></a>
          <button type="button" onclick="copyProdLink('${esc(p.id)}')" aria-label="Copiază link-ul" title="Copiază link">${I.share}</button>
        </div>

        <dl class="pd-specs">
          ${specs.map(([k, v]) => `<div><dt>${k}</dt><dd>${esc(v)}</dd></div>`).join('')}
        </dl>

        ${ONLINE_ORDER_ENABLED && !p.reserved ? `<details class="pd-more">
          <summary>Comandă online</summary>
          <div class="pd-more-body">
            <p>Preferi să comanzi direct de pe site? Adaugă produsul în coș și te sunăm pentru confirmare.</p>
            <div class="pd-buy-row">
              <div class="qty">
                <button type="button" onclick="changePQ(-1, ${p.stock || 1})" aria-label="Mai puțin">−</button>
                <span id="pq">${PQ}</span>
                <button type="button" onclick="changePQ(1, ${p.stock || 1})" aria-label="Mai mult">+</button>
              </div>
              <button type="button" class="btn ink" style="flex:1" onclick="addCurrentPQ('${esc(p.id)}', false)">${I.cart} Adaugă în coș</button>
            </div>
            ${montaj ? `<p class="pd-small">Montaj opțional: ${lei(montaj.priceRON)} / produs.</p>` : ''}
          </div>
        </details>` : ''}
      </div>
    </div>
  </div>

  <section class="pd-desc">
    <div class="wrap pd-desc-in">
      <h2>Despre produs</h2>
      ${p.desc ? `<p>${esc(p.desc).replace(/\n/g, '<br>')}</p>` : `<p><b>${esc(p.name)}</b> provine din magazinele din Germania${p.material ? `, realizat din ${esc(p.material)}` : ''}${p.color ? ` în nuanța ${esc(p.color)}` : ''}. Piesa se află fizic în depozitul nostru din ${esc(S.city)}, a fost verificată bucată cu bucată și încadrată corect în starea „${esc(s.name || '')}”.</p>`}
      <p>Poți veni să o vezi pe viu înainte de a o cumpăra. Te ajutăm cu informații despre transport și montaj la telefon sau pe WhatsApp.</p>
    </div>
  </section>

  <section class="pd-trust">
    <div class="wrap pd-trust-in">
      <div>${I.pin}<b>Showroom ${esc(S.city)}</b><span>Vezi și testezi înainte să plătești</span></div>
      <div>${I.check}<b>Stare descrisă clar</b><span>Fiecare piesă verificată de noi</span></div>
      <div>${I.shield}<b>Garanție ${esc(S.warrantyYears || 2)} ani</b><span>Pe toate produsele din outlet</span></div>
    </div>
  </section>

  ${related.length ? `<section class="sec">
    <div class="wrap">
      <div class="sh"><div><h2>Îți mai recomandăm</h2></div><a class="more" href="#/produse?cat=${esc(p.cat)}">Vezi toate</a></div>
      <div class="grid">${related.map(card).join('')}</div>
    </div>
  </section>` : ''}

  <div class="p-mobile-sticky-bar">
    <div class="p-ms-info"><span class="p-ms-price">${lei(p.priceRON)}</span><span class="p-ms-state">${p.reserved ? 'REZERVAT' : esc(s.name || '')}</span></div>
    <div class="p-ms-acts">
      ${p.reserved ? `
        <span class="p-ms-btn reserved">Rezervat</span>
        <a href="${getWhatsAppLink(p)}" target="_blank" rel="noopener" class="p-ms-btn wa" aria-label="WhatsApp" style="padding:9px 14px">${I.whatsapp}<span>Întreabă</span></a>
      ` : `
        <a href="${getWhatsAppLink(p)}" target="_blank" rel="noopener" class="p-ms-btn wa" aria-label="WhatsApp">${I.whatsapp}</a>
        <button type="button" class="p-ms-btn reserve" onclick="openReserveModal('${esc(p.id)}')">Rezervă gratuit</button>
      `}
    </div>
  </div>
</div>`;
};

const shipHTML = T => T.ships.map(s => `<button class="radio ${T.ship.id === s.id ? 'on' : ''} ${s.disabled ? 'dis' : ''}" ${s.disabled ? 'disabled' : `onclick="setShip('${s.id}')"`}><span class="dot"></span><span><b>${s.name}</b><small>${s.days}${s.disabled ? ` · doar pentru produse sub ${lei(s.maxRON)}` : ''}</small></span><span class="pr">${s.cost ? lei(s.cost) : 'Gratuit'}</span></button>`).join('');
const sumHTML = (T, act) => `<aside class="panel sum"><h3>Sumar comandă</h3>
  <div class="r"><span>Produse (${count()})</span><b class="num">${lei(T.sub)}</b></div>
  ${T.svc.map(s => `<div class="r"><span>${s.name} ×${s.q}</span><b class="num">${lei(s.tot)}</b></div>`).join('')}
  <div class="r"><span>${T.ship.name}</span><b class="num">${T.ship.cost ? lei(T.ship.cost) : 'Gratuit'}</b></div>
  <div class="r sv"><span>Economisești față de prețul nou</span><span class="num">${lei(T.was - T.sub)}</span></div>
  <div class="r t"><span>Total</span><span class="num">${lei(T.total)}</span></div>
  <div class="note">TVA inclus.${T.sub < S.freeShipOverRON ? ` Mai adaugă ${lei(S.freeShipOverRON - T.sub)} pentru livrare gratuită.` : ' Ai livrare gratuită.'}</div>${act}</aside>`;

V.cos = () => {
  if (!ONLINE_ORDER_ENABLED) return V.nf('Comenzile online nu sunt active momentan. Poți rezerva gratuit orice piesă pe pagina produsului sau pe WhatsApp și o vezi pe viu în showroom-ul din ' + esc(S.city) + '.');
  const T = totals();
  if (!T.L.length) return head('Coșul tău', null, [[null, 'Coș']]) + `<div class="wrap" style="padding:40px 20px 70px"><div class="empty"><h3>Coșul e gol</h3><p>Începe cu cele mai mari reduceri sau alege o categorie.</p><a class="btn red" href="#/produse?sort=disc">Vezi reducerile</a></div></div>`;
  return head('Coșul tău', `${count()} produse · economisești ${lei(T.was - T.sub)}`, [[null, 'Coș']]) + `<div class="wrap two"><div style="display:grid;gap:16px">
    <div class="panel"><h3>Produse</h3>${T.L.map(({ p, q, tot }) => `<div class="line"><a class="im" href="#/produs/${p.id}">${img(p)}</a>
      <div><a href="#/produs/${p.id}"><h4>${esc(p.name)}</h4></a><div class="m">${stBadge(p)} · ${lei(p.priceRON)} / buc.</div><button class="link" onclick="del('${p.id}')">Șterge</button></div>
      <div class="qty" style="height:40px"><button onclick="setQ('${p.id}',-1)" aria-label="Mai puțin">−</button><span>${q}</span><button onclick="setQ('${p.id}',1)" ${q >= p.stock ? 'disabled' : ''} aria-label="Mai mult">+</button></div><div class="tot num">${lei(tot)}</div></div>`).join('')}</div>
    <div class="panel"><h3>Servicii</h3>${DATA.services.map(s => `<label class="check"><input type="checkbox" id="svc-${s.id}" ${CART.svc[s.id] ? 'checked' : ''} onchange="toggleSvc('${s.id}')"><span><b>${s.name}</b> — ${lei(s.priceRON)} / produs</span></label>`).join('')}</div>
    <div class="panel"><h3>Livrare</h3>${shipHTML(T)}</div></div>
    ${sumHTML(T, `<a class="btn red block" href="#/checkout">Finalizează comanda ${I.arrow}</a><a class="btn outl block" href="#/produse" style="margin-top:8px">Continuă cumpărăturile</a>`)}</div>`;
};

const JUD = ['Alba','Arad','Argeș','Bacău','Bihor','Bistrița-Năsăud','Botoșani','Brașov','Brăila','București','Buzău','Caraș-Severin','Călărași','Cluj','Constanța','Covasna','Dâmbovița','Dolj','Galați','Giurgiu','Gorj','Harghita','Hunedoara','Ialomița','Iași','Ilfov','Maramureș','Mehedinți','Mureș','Neamț','Olt','Prahova','Satu Mare','Sălaj','Sibiu','Suceava','Teleorman','Timiș','Tulcea','Vaslui','Vâlcea','Vrancea'];
V.checkout = () => {
  if (!ONLINE_ORDER_ENABLED) return V.nf('Comenzile online nu sunt active momentan. Poți rezerva gratuit orice piesă pe pagina produsului sau pe WhatsApp și o vezi pe viu în showroom-ul din ' + esc(S.city) + '.');
  const T = totals(); if (!T.L.length) return V.cos();
  const f = (k, l, req, x) => { x = x || {}; const cls = `inp ${ERR.includes(k) ? 'err' : ''}`;
    const ctl = x.select ? `<select id="f-${k}" class="${cls}" onchange="FORM.${k}=this.value"><option value="">Alege…</option>${x.select.map(o => `<option ${FORM[k] === o ? 'selected' : ''}>${o}</option>`).join('')}</select>`
      : x.area ? `<textarea id="f-${k}" class="inp" rows="3" oninput="FORM.${k}=this.value" placeholder="${x.ph || ''}">${esc(FORM[k])}</textarea>`
      : `<input id="f-${k}" class="${cls}" value="${esc(FORM[k])}" oninput="FORM.${k}=this.value" placeholder="${x.ph || ''}" type="${x.type || 'text'}">`;
    return `<div class="${x.full ? 'full' : ''}"><label for="f-${k}">${l}${req ? ' <i>*</i>' : ''}</label>${ctl}</div>`; };
  return head('Finalizează comanda', 'O singură pagină. Te sunăm în 24h să confirmăm livrarea.', [['#/cos', 'Coș'], [null, 'Comandă']]) + `<div class="wrap two"><div style="display:grid;gap:16px">
    ${ERR.length ? `<div class="alert err">Completează câmpurile marcate cu roșu${ERR.includes('terms') ? ' și bifează acordul cu termenii' : ''}.</div>` : ''}
    <div class="panel"><h3>1. Datele tale</h3><div class="tog"><button class="${CART.type === 'pf' ? 'on' : ''}" onclick="setType('pf')">Persoană fizică</button><button class="${CART.type === 'pj' ? 'on' : ''}" onclick="setType('pj')">Firmă</button></div>
      <div class="frm">${CART.type === 'pj' ? f('firma', 'Denumire firmă', 1, { ph: 'SC Exemplu SRL' }) + f('cui', 'CUI', 1, { ph: 'RO12345678' }) : ''}
      ${f('nume', 'Nume și prenume', 1, { ph: 'Maria Ionescu' })}${f('tel', 'Telefon', 1, { ph: '07xx xxx xxx', type: 'tel' })}${f('email', 'Email', 1, { ph: 'nume@email.ro', type: 'email', full: 1 })}
      ${f('jud', 'Județ', 1, { select: JUD })}${f('loc', 'Localitate', 1, { ph: 'Satu Mare' })}${f('adr', 'Adresă de livrare', 1, { ph: 'Strada, număr, bloc, etaj, apartament', full: 1 })}
      ${f('obs', 'Observații (opțional)', 0, { area: 1, full: 1, ph: 'Ex: etaj 4 fără lift, sunați cu o zi înainte…' })}</div></div>
    <div class="panel"><h3>2. Livrare</h3>${shipHTML(T)}</div>
    <div class="panel"><h3>3. Plată</h3>${DATA.payments.map(m => `<button class="radio ${CART.pay === m.id ? 'on' : ''}" onclick="setPay('${m.id}')"><span class="dot"></span><span><b>${m.name}</b><small>${m.note}</small></span></button>`).join('')}
      ${CART.pay === 'card' ? '<div class="alert info">Pe site-ul real, aici se deschide pagina securizată a procesatorului de plăți. În prototip nu se încasează nimic.</div>' : ''}
      <label class="check" style="margin-top:12px"><input type="checkbox" id="terms" ${FORM.terms ? 'checked' : ''} onchange="FORM.terms=this.checked"><span>Sunt de acord cu termenii și condițiile și am citit starea fiecărui produs din coș. <i style="color:var(--red);font-style:normal">*</i></span></label></div>
  </div>${sumHTML(T, `<button class="btn red block" onclick="placeOrder()">Plasează comanda · ${lei(T.total)}</button><div class="note" style="text-align:center;margin:10px 0 0">Prototip: nu se încasează nimic.</div>`)}</div>`;
};
function placeOrder(){
  const req = ['nume', 'tel', 'email', 'jud', 'loc', 'adr'].concat(CART.type === 'pj' ? ['firma', 'cui'] : []);
  ERR = req.filter(k => !String(FORM[k] || '').trim());
  if (FORM.email && !/^\S+@\S+\.\S+$/.test(FORM.email)) ERR.push('email');
  if (FORM.tel && String(FORM.tel).replace(/\D/g, '').length < 10) ERR.push('tel');
  if (!FORM.terms) ERR.push('terms');
  if (ERR.length){ render(true); window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
  const id = 'MX-' + (41000 + Object.keys(ORDERS).length + 1);
  const currentTotals = totals();
  ORDERS[id] = { id, T: currentTotals, form: { ...FORM }, pay: byId(DATA.payments, CART.pay), type: CART.type };

  // Sync to WordPress backend if available
  if (window.MAXMOBILA_AJAX_URL) {
    const fd = new FormData();
    fd.append('action', 'maxmobila_submit_order');
    fd.append('nonce', window.MAXMOBILA_NONCE || '');
    fd.append('order_json', JSON.stringify(ORDERS[id]));
    fetch(window.MAXMOBILA_AJAX_URL, { method: 'POST', body: fd }).catch(e => console.log('Notice:', e));
  }

  CART.items = {}; CART.svc = {}; save(); go('#/comanda/' + id);
}
V.comanda = (id) => { const o = ORDERS[id]; if (!o) return V.nf('Comanda nu mai e în memorie. Prototipul nu salvează comenzile după refresh.');
  return `<div class="wrap"><div class="ok"><div class="ic">✓</div><div class="eyebrow">Comanda ${id}</div><h1>Mulțumim, ${esc(o.form.nume.split(' ')[0])}!</h1><p style="color:var(--mut)">Confirmarea a plecat pe <b>${esc(o.form.email)}</b>. Ai economisit <b style="color:var(--red)">${lei(o.T.was - o.T.sub)}</b> față de prețul nou.</p></div>
  <div class="steps4"><div><i>1</i><b>Te sunăm</b><span>În 24h la ${esc(o.form.tel)}, confirmăm stocul și data.</span></div><div><i>2</i><b>${o.pay.id === 'op' ? 'Proforma' : 'Pregătim marfa'}</b><span>${o.pay.id === 'op' ? 'O primești pe email; livrăm după plată.' : 'Verificăm și ambalăm fiecare piesă.'}</span></div><div><i>3</i><b>Livrare</b><span>${o.T.ship.name} · ${o.T.ship.days}.</span></div><div><i>4</i><b>${o.T.svc.length ? 'Montaj' : 'Gata'}</b><span>${o.T.svc.length ? 'Echipa noastră montează la tine acasă.' : 'Garanție 2 ani pe tot.'}</span></div></div>
  <div class="two" style="padding-top:0"><div class="panel"><h3>Produse</h3>${o.T.L.map(({ p, q, tot }) => `<div class="line"><div class="im">${img(p)}</div><div><h4>${esc(p.name)}</h4><div class="m">${q} × ${lei(p.priceRON)}</div></div><div></div><div class="tot num">${lei(tot)}</div></div>`).join('')}
  <p style="font-size:13.5px;color:var(--mut)"><b>Livrare la:</b> ${esc(o.form.adr)}, ${esc(o.form.loc)}, jud. ${esc(o.form.jud)}${o.type === 'pj' ? `<br><b>Factură:</b> ${esc(o.form.firma)} (${esc(o.form.cui)})` : ''}<br><b>Plată:</b> ${o.pay.name}</p></div>
  <aside class="panel"><div class="sum" style="position:static"><div class="r t" style="border:0;margin:0;padding:0"><span>Total</span><span class="num">${lei(o.T.total)}</span></div></div><a class="btn ink block" href="#/acasa" style="margin-top:14px">Înapoi la magazin</a></aside></div></div>`; };

V.despre = () => head('Cum funcționează outlet-ul', 'De unde vine mobila și ce înseamnă fiecare stare.', [[null, 'Despre']]) + `
<section class="sec"><div class="wrap" style="display:grid;gap:22px;max-width:980px">
  <div class="panel"><h3>De unde vine mobila</h3><p style="margin:0">Cumpărăm direct din Germania surplus de stoc, colecții scoase din catalog, retururi și mobilier din expoziție. Marfa ajunge în depozitul nostru din ${S.city}, o verificăm bucată cu bucată, o fotografiem și o punem pe site cu starea ei reală.</p></div>
  <div class="states">${DATA.states.map(s => `<a href="#/produse?st=${s.id}"><span class="st ${s.id}">${s.name}</span><b>${s.short}</b><p>${s.desc}</p></a>`).join('')}</div>
  <div class="panel"><h3>De ce e mai ieftin</h3><p style="margin:0">Magazinele din Germania plătesc depozitare pentru fiecare zi în care o canapea nu se vinde. Pentru ele e mai ieftin să elibereze spațiul. Noi o cumpărăm la preț de lot și o vindem cu o reducere medie de ${avgDisc}% față de prețul nou.</p></div>
</div></section>`;

V.contact = () => head('Showroom & contact', `Vino să vezi mobila pe viu, în ${S.city}.`, [[null, 'Contact']]) + `
<section class="sec"><div class="wrap two" style="padding-block:0">
  <div class="panel"><h3>Programează o vizită sau pune o întrebare</h3>
    <form class="frm" onsubmit="event.preventDefault();this.reset();toast('Mesaj trimis. Revenim în 24h (demo)')">
      <div><label for="c-n">Nume <i>*</i></label><input id="c-n" class="inp" required placeholder="Maria Ionescu"></div>
      <div><label for="c-t">Telefon <i>*</i></label><input id="c-t" class="inp" required placeholder="07xx xxx xxx"></div>
      <div class="full"><label for="c-s">Subiect</label><select id="c-s" class="inp"><option>Vreau să văd un produs în showroom</option><option>Întrebare despre un produs</option><option>Livrare / montaj</option><option>Altceva</option></select></div>
      <div class="full"><label for="c-m">Mesaj</label><textarea id="c-m" class="inp" rows="4" placeholder="Ex: aș vrea să văd colțarul Bruno sâmbătă dimineață"></textarea></div>
      <div class="full"><button class="btn red block">Trimite</button></div></form></div>
  <aside class="panel" style="display:grid;gap:14px">
    <div><div class="eyebrow">Telefon</div><div style="font:900 24px var(--fd);user-select:all">${S.phone}</div></div>
    <div><div class="eyebrow">Email</div><div style="font-weight:800;user-select:all">${S.email}</div></div>
    <div><div class="eyebrow">Adresă</div><div style="font-weight:700">${S.address}</div></div>
    <div><div class="eyebrow">Program</div><div>Luni–Vineri 9–18 · Sâmbătă 9–14</div></div>
    <a class="btn outl" href="https://www.google.com/maps/search/?api=1&query=Satu+Mare" target="_blank" rel="noopener">${I.pin} Deschide în Google Maps</a>
  </aside></div></section>`;

V.intern = () => V.nf('Această pagină a fost scoasă din funcțiune.');
V.nf = (m) => `<div class="wrap" style="padding:70px 20px"><div class="empty"><h3>Pagina nu a fost găsită</h3><p>${m || 'Linkul nu mai e valid.'}</p><a class="btn ink" href="#/acasa">Înapoi acasă</a></div></div>`;

/* ========================= ROUTER ========================= */
function parse(){ 
  const rawHash = location.hash || '';
  let m = rawHash.match(/^#\/([a-z]+)(?:\/([\w-]+))?(?:\?(.*))?$/); 
  if (!m || !m[1]) {
    const pathMatch = location.pathname.match(/\/produs\/([a-zA-Z0-9_-]+)/);
    const searchParams = new URLSearchParams(location.search);
    const pParam = searchParams.get('produs') || searchParams.get('p') || (pathMatch ? pathMatch[1] : null);
    if (pParam) {
      return { raw: '#/produs/' + pParam, page: 'produs', id: pParam, q: searchParams };
    }
    m = [, 'acasa'];
  }
  return { raw: rawHash, page: m[1], id: m[2], q: new URLSearchParams(m[3] || '') }; 
}
function qset(k, v){ 
  const p = parse(); 
  const page = (p.page && p.page !== 'acasa') ? p.page : 'produse';
  const q = p.q; 
  if (v === '' || v == null) q.delete(k); else q.set(k, v); 
  const s = q.toString(); 
  go(`#/${page}${p.id ? '/' + p.id : ''}${s ? '?' + s : ''}`); 
}
function go(h){ if (location.hash === h) render(); else location.hash = h; }
let LAST = '';
let INITIAL_SERVER_CONTENT = null;
let IS_FIRST_LOAD = true;
function render(keep){
  const { raw, page, id, q } = parse();
  const v = document.getElementById('view');
  if (!v) return;

  const hasRouteHash = /^#\/[a-z]+/.test(raw);

  // Check for specialized embed containers in server content
  const cosMount = document.getElementById('maxmobila-cos-embed');
  if (cosMount && (!hasRouteHash || page === 'cos')) {
    cosMount.innerHTML = V.cos();
    renderTop();
    return;
  }

  const checkoutMount = document.getElementById('maxmobila-checkout-embed');
  if (checkoutMount && (!hasRouteHash || page === 'checkout')) {
    checkoutMount.innerHTML = V.checkout();
    renderTop();
    return;
  }

  // Handle first load with server-rendered content
  if (IS_FIRST_LOAD) {
    IS_FIRST_LOAD = false;
    const hasChildren = v.children.length > 0 && v.textContent.trim().length > 0;
    if (hasChildren) {
      if (IS_HOME_PATH) {
        INITIAL_SERVER_CONTENT = v.innerHTML;
      }
      if (!hasRouteHash || raw === '#/' || (IS_HOME_PATH && raw === '#/acasa')) {
        renderTop();
        return;
      }
    }
  }

  // If navigating back to root or home, restore editable server content only when on the true home path
  if (IS_HOME_PATH && (!hasRouteHash || raw === '#/' || (page === 'acasa' && !q.get('f'))) && INITIAL_SERVER_CONTENT) {
    v.innerHTML = INITIAL_SERVER_CONTENT;
    renderTop();
    if (keep) window.scrollTo(0, window.scrollY); else window.scrollTo(0, 0);
    LAST = 'acasa/';
    return;
  }

  const key = page + '/' + (id || ''), y = window.scrollY;
  if (key !== LAST){ PQ = 1; if (page !== 'checkout') ERR = []; }
  
  v.innerHTML = (page === 'produs' || page === 'comanda') ? V[page](id) : (V[page] || V.acasa)(q);
  document.body.classList.toggle('has-sticky-bar', page === 'produs' && !!byId(P, id));
  renderTop();
  if (FILTER_UI.open) renderFilterDrawerContent();
  if (keep || key === LAST) window.scrollTo(0, y);
  else if (page === 'acasa' && q.get('f')) document.getElementById('faq').scrollIntoView();
  else window.scrollTo(0, 0);
  LAST = key;
}

  // Export global helpers for HTML inline onclick handlers
  window.qset = qset;
  window.go = go;
  window.add = add;
  window.del = del;
  window.setQ = setQ;
  window.toggleSvc = toggleSvc;
  window.setShip = setShip;
  window.setPay = setPay;
  window.setType = setType;
  window.placeOrder = placeOrder;
  window.toast = toast;
  window.openReserveModal = openReserveModal;
  window.closeReserveModal = closeReserveModal;
  window.submitReservation = submitReservation;
  window.copyProdLink = copyProdLink;
  window.openImgLightbox = openImgLightbox;
  window.stepLightbox = stepLightbox;
  window.closeImgLightbox = closeImgLightbox;
  window.selectProdImg = selectProdImg;
  window.openFilterDrawer = openFilterDrawer;
  window.closeFilterDrawer = closeFilterDrawer;
  window.toggleDrawerSection = toggleDrawerSection;
  window.toggleFilterVal = toggleFilterVal;
  window.setFilterSingleVal = setFilterSingleVal;
  window.setFilterPricePreset = setFilterPricePreset;
  window.applyFilterCustomPrice = applyFilterCustomPrice;
  window.resetAllFilters = resetAllFilters;
  window.changePQ = function(delta, maxStock) {
    PQ = Math.max(1, Math.min(maxStock || 99, PQ + delta));
    const el = document.getElementById('pq');
    if (el) el.textContent = PQ;
  };
  window.addCurrentPQ = function(id, goCheckout) {
    add(id, PQ);
    if (goCheckout) go('#/checkout');
  };
  window.setProdView = function(viewMode, label, btnEl, imgSrc) {
    const stage = document.getElementById('gal-stage');
    if (stage) {
      stage.setAttribute('data-view', viewMode || 'full');
      const stageImg = stage.querySelector('img');
      if (stageImg && imgSrc) stageImg.src = imgSrc;
    }
    const tag = document.getElementById('gal-view-tag');
    if (tag && label) tag.textContent = label + ' · Verificat în Satu Mare';
    if (btnEl && btnEl.parentElement) {
      btnEl.parentElement.querySelectorAll('.pd-thumb, .gal-thumb').forEach(b => b.classList.remove('on'));
      btnEl.classList.add('on');
    }
  };
  window.toggleFav = function(id, btnEl) {
    if (FAV_IDS[id]) {
      delete FAV_IDS[id];
      if (btnEl) { btnEl.classList.remove('on'); btnEl.innerHTML = '♡'; }
      toast('Produs eliminat de la favorite');
    } else {
      FAV_IDS[id] = true;
      if (btnEl) { btnEl.classList.add('on'); btnEl.innerHTML = '♥'; }
      toast('Produs salvat la favorite ♥');
    }
    try { localStorage.setItem('mx_favs', JSON.stringify(FAV_IDS)); } catch(e) {}
  };
  window.ratePage = function(score, label, btnEl) {
    if (btnEl && btnEl.parentElement) {
      btnEl.parentElement.querySelectorAll('.p-fb-item').forEach(b => b.classList.remove('on'));
      btnEl.classList.add('on');
    }
    const msg = document.getElementById('p-fb-msg');
    if (msg) msg.textContent = '✓ Mulțumim pentru evaluare (' + label + ')! Opinia ta ne ajută să îmbunătățim prezentarea produselor.';
    toast('Mulțumim pentru feedback!');
  };
  window.maxmobilaSubmitContact = function(form) {
  if (window.MAXMOBILA_AJAX_URL) {
    const fd = new FormData();
    fd.append('action', 'maxmobila_contact_submit');
    fd.append('nonce', window.MAXMOBILA_NONCE || '');
    fd.append('nume', form.querySelector('#c-n')?.value || '');
    fd.append('tel', form.querySelector('#c-t')?.value || '');
    fd.append('subiect', form.querySelector('#c-s')?.value || '');
    fd.append('mesaj', form.querySelector('#c-m')?.value || '');
    fetch(window.MAXMOBILA_AJAX_URL, { method: 'POST', body: fd }).catch(e => console.log('Notice:', e));
  }
  form.reset();
  toast('Mesaj trimis cu succes! Revenim în maximum 24h.');
};

  function syncHeaderMetrics() {
    const bar = document.getElementById('wpadminbar');
    let stickyTop = 0;
    if (bar && bar.getBoundingClientRect) {
      const rect = bar.getBoundingClientRect();
      if (rect.height > 0 && rect.bottom > 0) stickyTop = Math.round(rect.bottom);
    }
    if (document.documentElement && document.documentElement.style && document.documentElement.style.setProperty) {
      document.documentElement.style.setProperty('--mx-sticky-top', stickyTop + 'px');
    }
    const hdrEl = document.querySelector('header.hdr');
    if (hdrEl && hdrEl.classList) {
      hdrEl.classList.toggle('scrolled', (window.scrollY || 0) > 12);
    }
  }

  function initApp() {
    if (!document.getElementById('view')) return;
    renderStatic();
    render();
    syncHeaderMetrics();
    window.addEventListener('scroll', syncHeaderMetrics, { passive: true });
    window.addEventListener('resize', syncHeaderMetrics, { passive: true });
  }

  window.addEventListener('hashchange', () => render());

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
  } else {
    initApp();
  }
})();
