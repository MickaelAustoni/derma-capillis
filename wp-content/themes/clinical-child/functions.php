<?php
add_action( 'wp_enqueue_scripts', 'enqueue_parent_theme_style' );
function enqueue_parent_theme_style() {
 wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
}

/**
 * Outputs Schema.org structured data (JSON-LD) for local SEO.
 *
 * Helps Google and AI assistants (ChatGPT, Perplexity, etc.) understand the
 * business, its location in Draguignan and the services it offers.
 *
 * Note on duplication: the Yoast SEO plugin (wordpress-seo) already emits its
 * own JSON-LD graph (Organization / WebSite / WebPage / Breadcrumb), but the
 * free version does NOT output a full BeautySalon / LocalBusiness node with
 * address, geo coordinates, opening hours and priced offers — which is what
 * this function adds. The two are complementary, not redundant.
 *
 * If you later enable the Yoast Local SEO add-on (or any other plugin that
 * outputs LocalBusiness), disable this function to avoid a duplicate node:
 *   add_filter( 'derma_capillis_enable_jsonld', '__return_false' );
 */
add_action( 'wp_head', 'derma_capillis_jsonld_schema' );
function derma_capillis_jsonld_schema() {
	// Allow disabling this output via a one-line filter (see docblock above).
	if ( ! apply_filters( 'derma_capillis_enable_jsonld', true ) ) {
		return;
	}

	// The LocalBusiness node. A unique @id lets other schema reference it.
	$schema = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'BeautySalon',
		'@id'                => 'https://derma-capillis.com/#business',
		'name'               => 'Derma Capillis',
		'description'        => 'Institut N°1 du maquillage permanent, de la micropigmentation et de la tricopigmentation à Draguignan (Var). Dermographe certifiée, hygiène médicale, résultats naturels et sur-mesure.',
		'url'                => 'https://derma-capillis.com/',
		'logo'               => 'https://derma-capillis.com/wp-content/uploads/2023/12/logo-derma-capillis-dermographie-2.png',
		'image'              => 'https://derma-capillis.com/wp-content/uploads/2023/12/logo-derma-capillis-dermographie-1.png',
		'telephone'          => '+33760297628',
		'email'              => 'contact@derma-capillis.com',
		'priceRange'         => '€€',
		'currenciesAccepted' => 'EUR',
		'paymentAccepted'    => 'Espèces, Carte bancaire, Virement',
		// The practitioner behind the business (E-E-A-T / trust signal).
		'founder'            => array(
			'@type'    => 'Person',
			'name'     => 'Cécile Oliveira',
			'jobTitle' => 'Dermographe certifiée',
		),
		// Physical address — the key signal for local "near me" searches.
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '381 Boulevard Jean Mermoz',
			'addressLocality' => 'Draguignan',
			'addressRegion'   => "Provence-Alpes-Côte d'Azur",
			'postalCode'      => '83300',
			'addressCountry'  => 'FR',
		),
		// Approximate coordinates for Draguignan — replace with the exact
		// values from your Google Business Profile / Google Maps pin.
		'geo'                => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => '43.5403',
			'longitude' => '6.4669',
		),
		'hasMap'             => 'https://www.google.com/maps?q=381+Boulevard+Jean+Mermoz+83300+Draguignan',
		// Business hours (Monday to Saturday, 9am–7pm).
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '09:00',
				'closes'    => '19:00',
			),
		),
		// Official social profiles — reinforces entity identity for Google.
		'sameAs'             => array(
			'https://www.instagram.com/dermacapillis',
			'https://www.facebook.com/dermacapillis',
		),
		// Towns served around Draguignan (the Dracénie area).
		'areaServed'         => array(
			array( '@type' => 'City', 'name' => 'Draguignan' ),
			array( '@type' => 'City', 'name' => 'Trans-en-Provence' ),
			array( '@type' => 'City', 'name' => 'Flayosc' ),
			array( '@type' => 'City', 'name' => 'Les Arcs-sur-Argens' ),
			array( '@type' => 'City', 'name' => 'Lorgues' ),
			array( '@type' => 'City', 'name' => 'Vidauban' ),
			array( '@type' => 'City', 'name' => 'Le Muy' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Dracénie' ),
		),
		'knowsLanguage'      => 'fr',
		// Services offered, with starting prices where known.
		'makesOffer'         => array(
			array( '@type' => 'Offer', 'name' => 'Maquillage permanent des sourcils (poil à poil, poudré, ombré)', 'priceCurrency' => 'EUR', 'price' => '180', 'category' => 'Maquillage permanent' ),
			array( '@type' => 'Offer', 'name' => 'Maquillage permanent eyeliner', 'category' => 'Maquillage permanent' ),
			array( '@type' => 'Offer', 'name' => 'Maquillage permanent des lèvres', 'priceCurrency' => 'EUR', 'price' => '260', 'category' => 'Maquillage permanent' ),
			array( '@type' => 'Offer', 'name' => 'Micropigmentation grain de beauté', 'priceCurrency' => 'EUR', 'price' => '70', 'category' => 'Micropigmentation' ),
			array( '@type' => 'Offer', 'name' => 'Tricopigmentation / densification capillaire', 'priceCurrency' => 'EUR', 'price' => '499', 'category' => 'Tricopigmentation' ),
			array( '@type' => 'Offer', 'name' => 'Dermopigmentation réparatrice', 'category' => 'Dermopigmentation' ),
			array( '@type' => 'Offer', 'name' => 'Onglerie / prothésie ongulaire', 'category' => 'Onglerie' ),
		),
	);

	// Encode with unescaped unicode so accents (é) and the € sign stay readable.
	echo "\n<script type=\"application/ld+json\">\n"
		. wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
		. "\n</script>\n";
}