# IndiYatra local travel demo

Laravel 13, SQLite, Blade, Vite and Three.js. The screen gallery in `output/IndiYatra-Preview/index.html` links to the running site. The application renders live components. It never loads the gallery as a page background.

## Fresh local installation

Use PHP 8.3 or newer with SQLite, Composer and a Node version supported by Vite 8. Run these commands in a new, unpacked project directory.

```sh
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [IndiYatra](http://127.0.0.1:8000/). For an existing configured project, keep its environment and database. The additional sample items can be inserted with `php artisan db:seed --class=JourneySeeder`. The release includes compiled front-end files.

## Review routes

Inventory IDs below refer to a fresh seeded database. Use the search pages to locate records with different IDs. Account and confirmation screens require the appropriate local session.

1. [Your world awaits](http://127.0.0.1:8000/)
2. [India journey explorer](http://127.0.0.1:8000/country/india)
3. [Countries directory](http://127.0.0.1:8000/countries)
4. [Flight search](http://127.0.0.1:8000/flights)
5. [Aircraft and seat selection](http://127.0.0.1:8000/book/2/seats?travellers=2&seat=20E)
6. [Indonesia](http://127.0.0.1:8000/country/indonesia)
7. [France](http://127.0.0.1:8000/country/france)
8. [Global world explorer](http://127.0.0.1:8000/world)
9. [Tokyo](http://127.0.0.1:8000/tokyo)
10. [Flight results](http://127.0.0.1:8000/search?type=flight&travellers=2)
11. [Hotel search](http://127.0.0.1:8000/hotels)
12. [Japan](http://127.0.0.1:8000/country/japan)
13. [Bali resort](http://127.0.0.1:8000/book/24)
14. [Hotel walkthrough](http://127.0.0.1:8000/book/24/tour)
15. [Switzerland](http://127.0.0.1:8000/country/switzerland)
16. [Intercity buses](http://127.0.0.1:8000/buses)
17. [Traveller checkout](http://127.0.0.1:8000/book/2/checkout?travellers=2&seat=20E&fare=1)
18. [Train coach and berths](http://127.0.0.1:8000/book/38)
19. [Flight fares](http://127.0.0.1:8000/book/2)
20. [Offers](http://127.0.0.1:8000/offers)
21. [Train results](http://127.0.0.1:8000/trains)
22. [Account and profile](http://127.0.0.1:8000/account)
23. [My Trips](http://127.0.0.1:8000/my-trips)
24. [Bus sleeper selection](http://127.0.0.1:8000/book/42)
25. [Visa preparation](http://127.0.0.1:8000/visa)
26. [Experiences](http://127.0.0.1:8000/experiences)
27. [Premium journeys](http://127.0.0.1:8000/premium)
28. [Booking confirmation](http://127.0.0.1:8000/my-trips) — select View Trip Details after a demo booking.
29. [Japan holiday itinerary](http://127.0.0.1:8000/holidays/japan)
30. [Sign in](http://127.0.0.1:8000/login)
31. [Bali stays and map](http://127.0.0.1:8000/search?type=hotel&travellers=2)

The earlier globe is available at [/explore](http://127.0.0.1:8000/explore). Start the earlier Japan explorer at [/destinations/japan](http://127.0.0.1:8000/destinations/japan). Its Explore menu links to the four other Japan views.

## Scope

- Inventory, prices, seat availability, maps and travel information are illustrative. Seat and berth selections are lead traveller preferences. Capacity is tracked per inventory item. Checkout creates a local reservation with a payment preference. No payment processor, supplier reservation, ticketing or external refund is involved.
- Registration and login use Laravel email and password authentication. Passkeys and SMS are not connected. Preferences, saved traveller names and favourites use browser storage. Use fictional details on this development site.
- The visa page tracks local checklist progress and offers temporary file previews only. No visa applications or documents are sent. Newsletter and premium quote requests are stored on the local private disk with no email delivery.
- Itineraries use local templates. Multi-city planning goes to the planner. The room viewer pans and zooms photographs. The Bali map is schematic. Country models other than Japan use textured geographic outlines. Travel stories are photo galleries.
- Matching the supplied mockups involved reconstructed layouts and original artwork. Photos illustrate the sample journeys. See `public/credits.txt`, `public/photo-sources.json` and `output/voyage-prompts.md` for source notes and the initial image prompts.

## Aircraft viewer

Open [Select your seat](http://127.0.0.1:8000/book/2/seats) in a browser with WebGL 2. The procedural model lives in `resources/js/jet.js`. Camera controls, raycasting and seat synchronization live in `resources/js/aircraft.js`. The aircraft is a generic wide-body design with illustrative seating, independent of the airline or fare class. The flight search and fare pages offer a preview. The seat selection page and checkout save the lead traveller's choice. Choose Cabin, then point at a section to preview its sample price. Click a section or use the Economy, Premium and Business controls to approach the rows. Choose a seat on the aircraft or on the form. Aisle moves the camera inside the cabin beside the selected row. Drag in Aisle to look around. Rows 10–13 use Business, 14–19 use Premium Economy and 20–42 use Economy. The seat map updates the quoted fare. Checkout limits changes to the booked class. Pause stops automatic movement. Full screen and reset are available from the top toolbar.

## Verify

```sh
php artisan test --compact
npm run build
```

## Scene controls

The flight search and flight results pages include the live aircraft. Use Full screen on the seat page for the overhead class and seat view. The train and bus search pages use WebGL models in `resources/js/ground.js`. Drag across a vehicle to change the camera bearing, use Side view to inspect it and pause the movement with the first control. The default artwork remains visible if WebGL is unavailable. Use the train coach preview to choose a berth and coach before proceeding to checkout.

The hotel search banner offers three views. Room photos support drag, zoom and fullscreen. Destination-specific guides are available for India, France, Indonesia, Switzerland and Japan. The links and prices use local sample inventory.

For an offline visual review, open `output/Compare/index.html` from the separate comparison archive. It contains the original 31 reference images and browser captures. The original mockups do not ship with the application. The home, transport, hotel and country scenes reflect the updated visual direction and intentionally differ from the original Japan-themed backgrounds.

## Sleeper tours

Open [the train coach](http://127.0.0.1:8000/book/38) or [the bus](http://127.0.0.1:8000/book/42) and choose **3D tour**. Pick a quilt in the aisle or a berth on the map. **My berth** returns to the selected bed and **Aisle** returns to the overview. The photo view and the accessible form work independently of WebGL. These models illustrate the layout and do not represent a specific carrier's vehicles.
# indiyatri