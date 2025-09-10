@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Guidelines Section (Placed First) -->
            <div class="card shadow-lg">
                <div class="card-header bg-secondary text-white text-center">
                    <h4>Guidelines for Searching Flights & Hotels</h4>
                </div>
                <div class="card-body">
                    <h5 class="text-primary">Flight Search Guidelines</h5>
                    <ul>
                        <li><strong>Origin & Destination:</strong> Enter the **IATA airport code** for your departure and arrival airports.</li>
                        <li>
                            <strong>Examples:</strong>
                            <ul>
                                <li>JFK → John F. Kennedy International Airport (New York, USA)</li>
                                <li>LHR → London Heathrow Airport (London, UK)</li>
                                <li>DXB → Dubai International Airport (Dubai, UAE)</li>
                            </ul>
                        </li>
                        <li><strong>Departure Date:</strong> Select a future date in **YYYY-MM-DD** format.</li>
                        <li><strong>Class Options:</strong> Economy, Business, or First Class.</li>
                    </ul>

                    <h5 class="text-primary mt-4">Hotel Search Guidelines</h5>
                    <ul>
                        <li><strong>City Code:</strong> Use the **IATA city code** for your destination city.</li>
                        <li>
                            <strong>Examples:</strong>
                            <ul>
                                <li>NYC → New York City</li>
                                <li>LON → London</li>
                                <li>PAR → Paris</li>
                                <li>TOK → Tokyo</li>
                            </ul>
                        </li>
                        <li><strong>Check-in & Check-out Dates:</strong> Ensure your **check-out date is later than your check-in date**.</li>
                        <li><strong>Number of Guests:</strong> Specify how many adults and children will be staying.</li>
                    </ul>

                    <h5 class="text-primary mt-4">Common Travel Abbreviations</h5>
                    <ul>
                        <li><strong>IATA:</strong> International Air Transport Association (used for airport and city codes).</li>
                        <li><strong>JFK:</strong> John F. Kennedy International Airport (New York, USA).</li>
                        <li><strong>LAX:</strong> Los Angeles International Airport (USA).</li>
                        <li><strong>ORD:</strong> O’Hare International Airport (Chicago, USA).</li>
                        <li><strong>DXB:</strong> Dubai International Airport (UAE).</li>
                        <li><strong>HND:</strong> Haneda Airport (Tokyo, Japan).</li>
                        <li><strong>NYC:</strong> New York City (used for hotel searches).</li>
                        <li><strong>LON:</strong> London (used for hotel searches).</li>
                    </ul>
                </div>
            </div>

            <!-- Flight & Hotel Search Form -->
            <div class="card shadow-lg mt-4">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Find Your Perfect Flight & Hotel</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('booking.search.results') }}" method="POST">
                        @csrf
                        
                        <h5 class="mb-3">Flight Search</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="origin" class="form-label">Origin (Airport Code)</label>
                                <input type="text" class="form-control" name="origin" required placeholder="e.g. JFK (New York)">
                            </div>
                            <div class="col-md-6">
                                <label for="destination" class="form-label">Destination (Airport Code)</label>
                                <input type="text" class="form-control" name="destination" required placeholder="e.g. LHR (London Heathrow)">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="departure_date" class="form-label">Departure Date</label>
                                <input type="date" class="form-control" name="departure_date" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Hotel Search</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="city_code" class="form-label">City Code</label>
                                <input type="text" class="form-control" name="city_code" required placeholder="e.g. NYC, LON">
                            </div>
                            <div class="col-md-6">
                                <label for="check_in_date" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" name="check_in_date" required>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="check_out_date" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" name="check_out_date" required>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Search</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <small class="text-muted">Powered by Amadeus API</small>
            </div>
        </div>
    </div>
</div>


<main class="main-content">
                    		<div data-elementor-type="wp-page" data-elementor-id="7103" class="elementor elementor-7103">
				<div class="elementor-element elementor-element-54b0ca5b pageheader e-flex e-con-boxed e-con e-parent" data-id="54b0ca5b" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;content_width&quot;:&quot;boxed&quot;}" data-core-v316-plus="true">
					<div class="e-con-inner">
				<div class="elementor-element elementor-element-19284af9 elementor-widget elementor-widget-heading" data-id="19284af9" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
			<style>/*! elementor - v3.19.0 - 07-02-2024 */
.elementor-heading-title{padding:0;margin:0;line-height:1}.elementor-widget-heading .elementor-heading-title[class*=elementor-size-]>a{color:inherit;font-size:inherit;line-height:inherit}.elementor-widget-heading .elementor-heading-title.elementor-size-small{font-size:15px}.elementor-widget-heading .elementor-heading-title.elementor-size-medium{font-size:19px}.elementor-widget-heading .elementor-heading-title.elementor-size-large{font-size:29px}.elementor-widget-heading .elementor-heading-title.elementor-size-xl{font-size:39px}.elementor-widget-heading .elementor-heading-title.elementor-size-xxl{font-size:59px}</style><h1 class="elementor-heading-title elementor-size-default">Private Jet Charter</h1>		</div>
				</div>
				<div class="elementor-element elementor-element-65c37daa elementor-widget elementor-widget-html" data-id="65c37daa" data-element_type="widget" data-widget_type="html.default">
				<div class="elementor-widget-container">
			<p class="subtitle">MERCURY JETS™ is Your Leading Private Aviation Solution</p>
<div id="private_jet">
<div class="multiform" id="multiform">
    <form class="form" method="get" action="#" id="mainform" name="mainform" autocomplete="off" autocorrect="off" novalidate>
        <div class="form__options options">
            <!-- Air type switcher -->
            <label class="form__selector type-selector">
        <select class="form__type-selector" id="airtype" name="airtype" tabindex="0" aria-label="Fly type">
          <option value="one" id="oneway" selected>One way</option>
          <option value="round" id="roundtrip">Round trip</option>
          <option value="multi" id="multiway">Multi-city</option>
        </select>
      </label>
            <!-- Currency switcher -->
            <label class="form__selector currency-selector">
        <select class="form__currency-selector" id="aircur" name="aircur" tabindex="0" aria-label="Currency selector">
          <option value="USD" id="USD" selected>USD</option>
          <option value="EUR" id="EUR">EUR</option>
          <option value="GBP" id="GBP">GBP</option>
        </select>
      </label>
        </div>
        <div class="form__main-block" id="multiform_inner">
            <div class="form__input-block input-block way" id="b0">
                <!-- Airport -->
                <div class="dragndropper" data-blockid="b0"></div>
                <label class="form__input-label airport-label">
          <span class="form__icon icon-airport"></span>

          <input class="form__input input airport" placeholder="Leaving from" data-blockid="b0" id="airfrom"
            name="airport[]" type="text" autocomplete="off" value="" tabindex="0" aria-label="Departure">
        </label>
                <!-- Passengers number -->
                <div class="pax-block">
                    <div class="form__input-label pax-label" data-blockid="b0">
                        <div class="form__input input pax-input" data-blockid="b0" tabindex="0">
                            <span class="icon-pax"></span>
                            <span class="pax-val">2</span>
                            <span class="icon-pax-arrows"></span>
                        </div>
                    </div>
                    <div class="form__modal pax-modal">
                        <div class="modal-title">Passengers</div>
                        <div class="modal-input">
                            <button class="modal-btn minus-btn" data-blockid="b0">-</button>
                            <input class="modal-val" name="pax[]" type="number" id="airpax0" value="2" data-blockid="b0" aria-label="Number of passengers">
                            <button class="modal-btn plus-btn" data-blockid="b0">+</button>
                        </div>
                        <div class="modal-btns">
                            <button class="modal-btn modal-cancel-btn" data-blockid="b0">Cancel</button>
                            <button class="modal-btn modal-done-btn" data-blockid="b0">Done</button>
                        </div>


                    </div>
                </div>
                <div class="input-block__bottom">
                    <!-- Date of flight -->
                    <label class="form__input-label date-label">
            <span class="form__icon icon-date"></span>
            <input class="form__input input date" name="date[]" type="text" id="airdate0" data-blockid="b0" readonly
              value="" tabindex="0" aria-label="Fly date" lang="en-US">
          </label>
                    <!-- Time of flight -->
                    <label class="form__input-label time-label">
            <span class="form__icon icon-time"></span>
            <input class="form__input input time" name="time[]" type="time" value="09:00"
              id="airtime0" data-blockid="b0" tabindex="0" aria-label="Fly time">
          </label>
                    <!-- Buttons -->
                    <div class="form__btns">
                        <button class="form__btn remove-btn" style="visibility:hidden;display:none" data-blockid="b0" aria-label="Remove"></button>
                        <button class="form__btn add-btn" data-blockid="b0" tabindex="0" aria-label="Add"></button>
                    </div>
                </div>
            </div>
            <div class="form__input-block input-block" id="blast">
                <!-- Airport -->
                <div class="dragndropper" data-blockid="blast"></div>
                <label class="form__input-label airport-label">
          <span class="form__icon icon-airport"></span>
          <input class="form__input input airport" placeholder="Going to" data-blockid="blast" name="airport[]"
            id="airto" type="text" autocomplete="off" value="" tabindex="0" aria-label="Arrival">
        </label>
                <!-- Passengers number -->
                <div class="pax-block">
                    <div class="form__input-label pax-label" data-blockid="blast" style="display:none">
                        <div class="form__input input pax-input" data-blockid="blast">
                            <span class="icon-pax"></span>
                            <span class="pax-val">2</span>
                            <span class="icon-pax-arrows"></span>
                        </div>
                    </div>
                    <div class="form__modal pax-modal">
                        <div class="modal-title">Passengers</div>
                        <div class="modal-input">
                            <button class="modal-btn minus-btn" data-blockid="blast">-</button>
                            <input class="modal-val" name="pax[]" type="text" id="airpaxlast" value="2" data-blockid="blast" aria-label="Number of passengers">
                            <button class="modal-btn plus-btn" data-blockid="blast">+</button>
                        </div>
                        <div class="modal-btns">
                            <button class="modal-btn modal-cancel-btn" data-blockid="blast">Cancel</button>
                            <button class="modal-btn modal-done-btn" data-blockid="blast">Done</button>
                        </div>
                    </div>
                </div>
                <div class="input-block__bottom" style="display:none">
                    <!-- Date of flight -->
                    <label class="form__input-label date-label last-hidden" style="display:none">
            <span class="form__icon icon-date"></span>
            <input class="form__input input date" name="date[]" type="text" id="airdatelast" value=""
              data-blockid="blast" readonly aria-label="Arrival date" lang="en-US">
          </label>
                    <!-- Time of flight -->
                    <label class="form__input-label time-label last-hidden" style="display:none">
            <span class="form__icon icon-time"></span>
            <input class="form__input input time" name="time[]" type="time"  value="09:00"
              id="airtimelast" data-blockid="blast" aria-label="Arrival time">
          </label>
                    <!-- Buttons -->
                    <div class="form__btns last-hidden">
                        <button class="form__btn remove-btn" style="display:none" data-blockid="blast" aria-label="Add"></button>
                        <button class="form__btn add-btn" data-blockid="blast" style="display: none" aria-label="Remove"></button>
                    </div>
                </div>

            </div>
            <!-- Search button -->
            <div class="form__bottom-block">
                <button class="form__btn submit-btn" id="submitform" type="submit" tabindex="0"><span class="icon-search"></span>Search</button>
            </div>
        </div>
    </form>
    <p id="mf__tp"><a href="/private-jet-charter-cost-estimator/#customers"><strong>Excellent 5.0</strong> out of 5 <span class="elementor-hidden-phone">based on 884 reviews</span> <img decoding="async" src="https://app.mercuryjets.com/tp.svg" alt="trustpilot" width="75" height="18"></a></p>

    <div class="placeholder" style="display: none;"></div>
    <div class="search-result" id="searchresult" style="display: none;">

    </div>
    <div class="inquiry-form" id="inquiry-form" style="display: none;">

    </div>

    <script>
        let firmInfo = {
            domain: 'https://app.mercuryjets.com/api/',
            curlist: ['USD', 'EUR', 'GBP'],
            name: 'Mercury Jets',
            phone: '+1 877-359-6732',
            address: '244 Fifth Avenue, Suite D-273 New York, NY 10001',
            mail: 'info@mercuryjets.com',
            logo: '/multiform/assets/mercuryLogoSprite.svg#logoMain',
        };
        let lang = 'en';
        window.dataLayer = window.dataLayer || [];
        window.uetq = window.uetq || [];
        dataLayer.push({
            'event': 'New_form'
        });
        dataLayer.push({
            'form_lang': lang
        });
    </script>
</div>
</div>		</div>
				</div>
					</div>
				</div>

@endsection
