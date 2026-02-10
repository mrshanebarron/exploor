<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Provider;
use App\Models\Service;
use App\Models\Quote;
use App\Models\QuoteDay;
use App\Models\QuoteItem;
use App\Models\Reservation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Carlos Mendoza',
            'email' => 'admin@exploor.pe',
            'password' => Hash::make('password'),
        ]);

        $agent = User::create([
            'name' => 'María García',
            'email' => 'maria@exploor.pe',
            'password' => Hash::make('password'),
        ]);

        // Providers
        $belmond = Provider::create([
            'name' => 'Belmond Hotel Monasterio',
            'type' => 'hotel',
            'location' => 'Cusco',
            'region' => 'Cusco',
            'contact_name' => 'Roberto Flores',
            'contact_email' => 'reservas@belmond.pe',
            'contact_phone' => '+51 84 604000',
            'rating' => '5',
            'is_active' => true,
            'image_url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&q=80',
        ]);

        $tambo = Provider::create([
            'name' => 'Tambo del Inka',
            'type' => 'hotel',
            'location' => 'Sacred Valley',
            'region' => 'Cusco',
            'contact_name' => 'Ana Quispe',
            'contact_email' => 'reservas@tambodelinka.com',
            'contact_phone' => '+51 84 581777',
            'rating' => '5',
            'is_active' => true,
            'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
        ]);

        $titilaka = Provider::create([
            'name' => 'Titilaka Lodge',
            'type' => 'hotel',
            'location' => 'Lake Titicaca',
            'region' => 'Puno',
            'contact_name' => 'Luis Mamani',
            'contact_email' => 'info@titilaka.pe',
            'contact_phone' => '+51 1 7005106',
            'rating' => '5',
            'is_active' => true,
            'image_url' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&q=80',
        ]);

        $inkaExpress = Provider::create([
            'name' => 'Inka Express',
            'type' => 'transport',
            'location' => 'Cusco',
            'region' => 'Cusco',
            'contact_name' => 'Pedro Huamán',
            'contact_email' => 'transport@inkaexpress.pe',
            'contact_phone' => '+51 84 247887',
            'rating' => '4',
            'is_active' => true,
        ]);

        $andeanTrails = Provider::create([
            'name' => 'Andean Trails Peru',
            'type' => 'activity',
            'location' => 'Cusco',
            'region' => 'Cusco',
            'contact_name' => 'Jorge Ccahuana',
            'contact_email' => 'tours@andeantrails.pe',
            'contact_phone' => '+51 84 261948',
            'rating' => '5',
            'is_active' => true,
        ]);

        $peruRail = Provider::create([
            'name' => 'PeruRail',
            'type' => 'transport',
            'location' => 'Cusco',
            'region' => 'Cusco',
            'contact_name' => 'Reservations',
            'contact_email' => 'reservas@perurail.com',
            'contact_phone' => '+51 84 581414',
            'rating' => '4',
            'is_active' => true,
        ]);

        $gastronPeru = Provider::create([
            'name' => 'Gastrón Perú',
            'type' => 'restaurant',
            'location' => 'Cusco',
            'region' => 'Cusco',
            'contact_name' => 'Chef Miguel Torres',
            'contact_email' => 'reservas@gastronperu.com',
            'contact_phone' => '+51 84 232404',
            'rating' => '5',
            'is_active' => true,
        ]);

        $skylodge = Provider::create([
            'name' => 'Skylodge Adventure Suites',
            'type' => 'hotel',
            'location' => 'Sacred Valley',
            'region' => 'Cusco',
            'contact_name' => 'Reservations',
            'contact_email' => 'info@naturavive.com',
            'contact_phone' => '+51 84 252424',
            'rating' => '5',
            'is_active' => true,
            'image_url' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80',
        ]);

        // Services - Belmond
        $s1 = Service::create(['provider_id' => $belmond->id, 'name' => 'Deluxe Room - Single Night', 'type' => 'accommodation', 'description' => 'Luxurious room in a 16th-century monastery with oxygen-enriched air system', 'cost_price' => 280, 'sell_price' => 420, 'duration' => '1 night', 'location' => 'Cusco', 'max_pax' => 2, 'includes' => 'Breakfast, WiFi, Oxygen system, Minibar']);
        $s2 = Service::create(['provider_id' => $belmond->id, 'name' => 'Suite - Single Night', 'type' => 'accommodation', 'description' => 'Premium suite with private terrace overlooking the courtyard', 'cost_price' => 450, 'sell_price' => 680, 'duration' => '1 night', 'location' => 'Cusco', 'max_pax' => 3, 'includes' => 'Breakfast, WiFi, Oxygen system, Minibar, Butler service']);

        // Services - Tambo
        $s3 = Service::create(['provider_id' => $tambo->id, 'name' => 'Valley View Room', 'type' => 'accommodation', 'description' => 'Spacious room with views of the Vilcanota River and Andes mountains', 'cost_price' => 180, 'sell_price' => 290, 'duration' => '1 night', 'location' => 'Sacred Valley', 'max_pax' => 2, 'includes' => 'Breakfast, Pool access, Spa access']);

        // Services - Titilaka
        $s4 = Service::create(['provider_id' => $titilaka->id, 'name' => 'Lake View Suite', 'type' => 'accommodation', 'description' => 'All-inclusive luxury suite overlooking Lake Titicaca', 'cost_price' => 350, 'sell_price' => 550, 'duration' => '1 night', 'location' => 'Lake Titicaca', 'max_pax' => 2, 'includes' => 'All meals, Excursions, Open bar, Transfers']);

        // Services - Transport
        $s5 = Service::create(['provider_id' => $inkaExpress->id, 'name' => 'Airport Transfer - Cusco', 'type' => 'transport', 'description' => 'Private transfer from Alejandro Velasco Astete Airport to hotel', 'cost_price' => 15, 'sell_price' => 35, 'duration' => '30 min', 'location' => 'Cusco', 'max_pax' => 4]);
        $s6 = Service::create(['provider_id' => $inkaExpress->id, 'name' => 'Cusco to Sacred Valley Transfer', 'type' => 'transport', 'description' => 'Private van transfer with stops at Chinchero and Maras Salt Mines', 'cost_price' => 45, 'sell_price' => 85, 'duration' => '3 hours', 'location' => 'Cusco - Sacred Valley', 'max_pax' => 6, 'includes' => 'English-speaking driver, Water, Snacks']);
        $s7 = Service::create(['provider_id' => $peruRail->id, 'name' => 'Vistadome Train - Ollantaytambo to Aguas Calientes', 'type' => 'transport', 'description' => 'Panoramic dome train through Sacred Valley to Machu Picchu pueblo', 'cost_price' => 75, 'sell_price' => 110, 'duration' => '1.5 hours', 'location' => 'Ollantaytambo - Aguas Calientes', 'max_pax' => 2, 'includes' => 'Snack, Entertainment, Panoramic windows']);
        $s8 = Service::create(['provider_id' => $peruRail->id, 'name' => 'Hiram Bingham Train - Luxury', 'type' => 'transport', 'description' => '1920s Pullman-style luxury train with gourmet dining and live music', 'cost_price' => 280, 'sell_price' => 450, 'duration' => '3.5 hours', 'location' => 'Poroy - Aguas Calientes', 'max_pax' => 2, 'includes' => 'Brunch, Cocktails, Live music, Guided tour of Machu Picchu']);

        // Services - Activities
        $s9 = Service::create(['provider_id' => $andeanTrails->id, 'name' => 'Cusco City Walking Tour', 'type' => 'activity', 'description' => 'Half-day guided tour of Cusco: Plaza de Armas, Qorikancha, San Pedro Market', 'cost_price' => 25, 'sell_price' => 55, 'duration' => '4 hours', 'location' => 'Cusco', 'max_pax' => 8, 'includes' => 'English-speaking guide, Museum entries']);
        $s10 = Service::create(['provider_id' => $andeanTrails->id, 'name' => 'Machu Picchu Guided Tour', 'type' => 'activity', 'description' => 'Full guided tour of Machu Picchu with licensed English-speaking guide', 'cost_price' => 40, 'sell_price' => 95, 'duration' => '3 hours', 'location' => 'Machu Picchu', 'max_pax' => 8, 'includes' => 'Licensed guide, Entry ticket (Circuit 1 or 2)']);
        $s11 = Service::create(['provider_id' => $andeanTrails->id, 'name' => 'Sacred Valley Full Day Tour', 'type' => 'activity', 'description' => 'Pisac ruins, Pisac Market, Ollantaytambo fortress, Chinchero weaving', 'cost_price' => 55, 'sell_price' => 120, 'duration' => 'Full day', 'location' => 'Sacred Valley', 'max_pax' => 6, 'includes' => 'Guide, Lunch, Entrance fees, Transport']);
        $s12 = Service::create(['provider_id' => $andeanTrails->id, 'name' => 'Rainbow Mountain Trek', 'type' => 'activity', 'description' => 'Full-day trek to Vinicunca (Rainbow Mountain) at 5,200m altitude', 'cost_price' => 35, 'sell_price' => 80, 'duration' => 'Full day', 'location' => 'Cusipata', 'max_pax' => 10, 'includes' => 'Guide, Breakfast, Lunch, Transport, Walking poles']);
        $s13 = Service::create(['provider_id' => $andeanTrails->id, 'name' => 'Cooking Class - Peruvian Cuisine', 'type' => 'activity', 'description' => 'Market visit and hands-on cooking class with local chef', 'cost_price' => 30, 'sell_price' => 65, 'duration' => '4 hours', 'location' => 'Cusco', 'max_pax' => 8, 'includes' => 'Market tour, Ingredients, Recipes, Pisco sour welcome']);

        // Services - Meals
        $s14 = Service::create(['provider_id' => $gastronPeru->id, 'name' => 'Tasting Menu Dinner', 'type' => 'meal', 'description' => 'Seven-course tasting menu featuring contemporary Peruvian cuisine', 'cost_price' => 45, 'sell_price' => 75, 'duration' => '2.5 hours', 'location' => 'Cusco', 'max_pax' => 6, 'includes' => 'Amuse-bouche, 7 courses, Petit fours']);
        $s15 = Service::create(['provider_id' => $gastronPeru->id, 'name' => 'Lunch Reservation', 'type' => 'meal', 'description' => 'Three-course lunch at award-winning restaurant', 'cost_price' => 20, 'sell_price' => 35, 'duration' => '1.5 hours', 'location' => 'Cusco', 'max_pax' => 8]);

        // Services - Skylodge
        $s16 = Service::create(['provider_id' => $skylodge->id, 'name' => 'Skylodge Night - Via Ferrata', 'type' => 'accommodation', 'description' => 'Transparent capsule lodge hanging 400m above Sacred Valley. Includes via ferrata climb up and zipline down.', 'cost_price' => 280, 'sell_price' => 450, 'duration' => '1 night', 'location' => 'Sacred Valley', 'max_pax' => 2, 'includes' => 'Dinner, Breakfast, Via ferrata equipment, Zipline descent']);

        // Sample Quote - Luxury Anniversary Trip
        $quote1 = Quote::create([
            'user_id' => $admin->id, 'reference' => 'EXP-2026-0001',
            'client_name' => 'James & Sarah Mitchell', 'client_email' => 'j.mitchell@email.com',
            'client_country' => 'United States', 'start_date' => '2026-04-15', 'end_date' => '2026-04-21',
            'adults' => 2, 'status' => 'sent', 'trip_style' => 'luxury',
            'client_notes' => 'Anniversary trip. Interested in history, food, and unique experiences.',
            'sent_at' => now()->subDays(3),
        ]);

        $d1 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 1, 'date' => '2026-04-15', 'title' => 'Arrival in Cusco', 'location' => 'Cusco', 'description' => 'Welcome to Peru! Private transfer and rest to acclimatize.']);
        QuoteItem::create(['quote_day_id' => $d1->id, 'service_id' => $s5->id, 'provider_id' => $inkaExpress->id, 'name' => 'Airport Transfer', 'type' => 'transport', 'time_slot' => 'afternoon', 'cost_price' => 15, 'sell_price' => 35, 'quantity' => 1, 'sort_order' => 1]);
        QuoteItem::create(['quote_day_id' => $d1->id, 'service_id' => $s2->id, 'provider_id' => $belmond->id, 'name' => 'Belmond Suite', 'type' => 'accommodation', 'time_slot' => 'evening', 'cost_price' => 450, 'sell_price' => 680, 'quantity' => 1, 'sort_order' => 2]);

        $d2 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 2, 'date' => '2026-04-16', 'title' => 'Cusco — Culture & Cuisine', 'location' => 'Cusco', 'description' => 'Discover the ancient Inca capital with a walking tour and cooking class.']);
        QuoteItem::create(['quote_day_id' => $d2->id, 'service_id' => $s9->id, 'provider_id' => $andeanTrails->id, 'name' => 'Cusco City Walking Tour', 'type' => 'activity', 'time_slot' => 'morning', 'cost_price' => 25, 'sell_price' => 55, 'quantity' => 2, 'sort_order' => 1]);
        QuoteItem::create(['quote_day_id' => $d2->id, 'service_id' => $s13->id, 'provider_id' => $andeanTrails->id, 'name' => 'Cooking Class', 'type' => 'activity', 'time_slot' => 'afternoon', 'cost_price' => 30, 'sell_price' => 65, 'quantity' => 2, 'sort_order' => 2]);
        QuoteItem::create(['quote_day_id' => $d2->id, 'service_id' => $s2->id, 'provider_id' => $belmond->id, 'name' => 'Belmond Suite', 'type' => 'accommodation', 'time_slot' => 'evening', 'cost_price' => 450, 'sell_price' => 680, 'quantity' => 1, 'sort_order' => 3]);

        $d3 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 3, 'date' => '2026-04-17', 'title' => 'Sacred Valley Discovery', 'location' => 'Sacred Valley', 'description' => 'Transfer to Sacred Valley with stops at ancient sites.']);
        QuoteItem::create(['quote_day_id' => $d3->id, 'service_id' => $s6->id, 'provider_id' => $inkaExpress->id, 'name' => 'Transfer to Sacred Valley', 'type' => 'transport', 'time_slot' => 'morning', 'cost_price' => 45, 'sell_price' => 85, 'quantity' => 1, 'sort_order' => 1]);
        QuoteItem::create(['quote_day_id' => $d3->id, 'service_id' => $s11->id, 'provider_id' => $andeanTrails->id, 'name' => 'Sacred Valley Full Day Tour', 'type' => 'activity', 'time_slot' => 'full_day', 'cost_price' => 55, 'sell_price' => 120, 'quantity' => 2, 'sort_order' => 2]);
        QuoteItem::create(['quote_day_id' => $d3->id, 'service_id' => $s3->id, 'provider_id' => $tambo->id, 'name' => 'Tambo del Inka', 'type' => 'accommodation', 'time_slot' => 'evening', 'cost_price' => 180, 'sell_price' => 290, 'quantity' => 1, 'sort_order' => 3]);

        $d4 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 4, 'date' => '2026-04-18', 'title' => 'Machu Picchu', 'location' => 'Machu Picchu', 'description' => 'The crown jewel — train to Machu Picchu with guided tour.']);
        QuoteItem::create(['quote_day_id' => $d4->id, 'service_id' => $s7->id, 'provider_id' => $peruRail->id, 'name' => 'Vistadome Train', 'type' => 'transport', 'time_slot' => 'morning', 'cost_price' => 75, 'sell_price' => 110, 'quantity' => 2, 'sort_order' => 1]);
        QuoteItem::create(['quote_day_id' => $d4->id, 'service_id' => $s10->id, 'provider_id' => $andeanTrails->id, 'name' => 'Machu Picchu Guided Tour', 'type' => 'activity', 'time_slot' => 'morning', 'cost_price' => 40, 'sell_price' => 95, 'quantity' => 2, 'sort_order' => 2]);
        QuoteItem::create(['quote_day_id' => $d4->id, 'service_id' => $s3->id, 'provider_id' => $tambo->id, 'name' => 'Tambo del Inka', 'type' => 'accommodation', 'time_slot' => 'evening', 'cost_price' => 180, 'sell_price' => 290, 'quantity' => 1, 'sort_order' => 3]);

        $d5 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 5, 'date' => '2026-04-19', 'title' => 'Skylodge Adventure', 'location' => 'Sacred Valley', 'description' => 'Sleep hanging from a cliff in transparent capsules — unforgettable.']);
        QuoteItem::create(['quote_day_id' => $d5->id, 'service_id' => $s16->id, 'provider_id' => $skylodge->id, 'name' => 'Skylodge Night', 'type' => 'accommodation', 'time_slot' => 'full_day', 'cost_price' => 280, 'sell_price' => 450, 'quantity' => 1, 'sort_order' => 1]);

        $d6 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 6, 'date' => '2026-04-20', 'title' => 'Farewell Dinner', 'location' => 'Cusco', 'description' => 'Return to Cusco for a final evening of fine dining.']);
        QuoteItem::create(['quote_day_id' => $d6->id, 'service_id' => $s6->id, 'provider_id' => $inkaExpress->id, 'name' => 'Transfer back to Cusco', 'type' => 'transport', 'time_slot' => 'morning', 'cost_price' => 45, 'sell_price' => 85, 'quantity' => 1, 'sort_order' => 1]);
        QuoteItem::create(['quote_day_id' => $d6->id, 'service_id' => $s14->id, 'provider_id' => $gastronPeru->id, 'name' => 'Farewell Tasting Menu', 'type' => 'meal', 'time_slot' => 'evening', 'cost_price' => 45, 'sell_price' => 75, 'quantity' => 2, 'sort_order' => 2]);
        QuoteItem::create(['quote_day_id' => $d6->id, 'service_id' => $s1->id, 'provider_id' => $belmond->id, 'name' => 'Belmond Deluxe Room', 'type' => 'accommodation', 'time_slot' => 'evening', 'cost_price' => 280, 'sell_price' => 420, 'quantity' => 1, 'sort_order' => 3]);

        $d7 = QuoteDay::create(['quote_id' => $quote1->id, 'day_number' => 7, 'date' => '2026-04-21', 'title' => 'Departure', 'location' => 'Cusco', 'description' => 'Private transfer to airport. ¡Hasta pronto!']);
        QuoteItem::create(['quote_day_id' => $d7->id, 'service_id' => $s5->id, 'provider_id' => $inkaExpress->id, 'name' => 'Airport Transfer', 'type' => 'transport', 'time_slot' => 'morning', 'cost_price' => 15, 'sell_price' => 35, 'quantity' => 1, 'sort_order' => 1]);

        $quote1->recalculateTotals();

        // Quote 2 - Draft family trip
        Quote::create([
            'user_id' => $agent->id, 'reference' => 'EXP-2026-0002',
            'client_name' => 'The Wilson Family', 'client_email' => 'wilson.family@email.com',
            'client_country' => 'Australia', 'start_date' => '2026-07-01', 'end_date' => '2026-07-08',
            'adults' => 2, 'children' => 2, 'status' => 'draft', 'trip_style' => 'family',
            'internal_notes' => 'Family with kids aged 8 and 12. Want adventure but safe.',
        ]);

        // Quote 3 - Converted to reservation
        $quote3 = Quote::create([
            'user_id' => $admin->id, 'reference' => 'EXP-2026-0003',
            'client_name' => 'Dr. Elena Vasquez', 'client_email' => 'elena.v@research.org',
            'client_country' => 'Spain', 'start_date' => '2026-03-10', 'end_date' => '2026-03-15',
            'adults' => 1, 'status' => 'converted', 'trip_style' => 'cultural',
            'total_cost' => 1200, 'total_price' => 1850, 'margin_percent' => 54.17,
            'accepted_at' => now()->subDays(10),
        ]);

        Reservation::create([
            'quote_id' => $quote3->id, 'user_id' => $admin->id, 'reference' => 'RES-2026-0001',
            'status' => 'confirmed', 'total_amount' => 1850, 'amount_paid' => 925,
            'balance_due' => 925, 'payment_due_date' => '2026-03-01', 'confirmed_at' => now()->subDays(8),
        ]);
    }
}
