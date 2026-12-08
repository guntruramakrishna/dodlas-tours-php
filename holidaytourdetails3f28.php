<?php
$pageTitle       = 'GOLDEN GOA — Dodla\'s Tours & Travels';
$pageDescription = 'GOLDEN GOA - Authentic pilgrimage yatra and holiday tour package by Dodla\'s Tours & Travels, Vijayawada. Established 1962.';
$activeNav       = 'holidays';
$showCtaBanner   = true;
$needsDetailTabs = true;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       INNER PAGE BANNER (CREAM + ANTIQUE GOLD + COFFEE BROWN)
       ========================================================================== -->
  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Holiday Tour Package &bull; Est. 1962</span>
        <h1 class="inner-banner-title">GOLDEN GOA</h1>
        <p class="inner-banner-desc">Six decades of devotion, authentic itineraries, and trusted service under the stewardship of Dodla's Tours &amp; Travels.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <a href="<?= dodla_url('holidaytours') ?>">Holiday Tours</a>
          <span>/</span>
          <span>GOLDEN GOA</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       AUTHENTIC TOUR CONTENT (ITINERARY / PRICE / GALLERY)
       ========================================================================== -->
<section class="section-reservation-page">
        <div class="container">
            <div class="reservation-page">
                <!-- STEP -->
                <div class="reservation_step">
                   <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#itinerary">Itinerary</a></li>
    <li><a data-toggle="tab" href="#price">Date & Price Info</a></li>
   
	 <li><a data-toggle="tab" href="#gallery">Gallery</a></li>
  </ul>
                </div>
                <!-- END / STEP -->
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
    <!-- PRICE HIGHLIGHT BOX injected by redesign -->
    <div style="background: linear-gradient(135deg, #0A2E20 0%, #061F16 100%); border-radius:14px; padding: 24px; margin-bottom:22px; box-shadow: 0 8px 24px rgba(6, 31, 22,0.2);">
      <span style="font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#D4AF37; font-weight:700;">Golden Goa Package</span>
      <div style="margin: 12px 0 8px; font-family:var(--font-serif); font-size:28px; font-weight:800; color:#FFFFFF;">
        &#8377;18,999 <span style='font-size:12px;font-weight:400;color:#4E6B5E;'>per person</span>
      </div>
      <div style="font-size:12.5px; color:#D8C5AE; margin-bottom:16px;">
        <svg width="12" height="12" viewBox="0 0 24 24" style="vertical-align:middle; margin-right:4px;"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="#D4AF37" stroke-width="2" fill="none"/></svg>
        Available Year Round
      </div>
      <a href="<?= dodla_url('contact') ?>" style="display:block; text-align:center; background:#C5A059; color:#FFFFFF; padding:11px; border-radius:8px; font-weight:700; font-size:13px; text-decoration:none; letter-spacing:0.05em; margin-bottom:10px;">
        &#9993; Send Enquiry
      </a>
      <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla%27s%20Tours%2C%20I%20want%20to%20book%20holidaytourdetails3f28" target="_blank" rel="noopener noreferrer" style="display:flex; align-items:center; justify-content:center; gap:7px; background:#25D366; color:#FFFFFF; padding:10px; border-radius:8px; font-weight:700; font-size:13px; text-decoration:none;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="#fff"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m4.52 13.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
        WhatsApp Enquiry
      </a>
    </div>
                                                  <div class="sidebar"> 
							<div class="reservation-room-selected ">
                                <div class="reservation-room-seleted_current bg-blue">
                                    <h6><a href="#"><h6>GOLDEN GOA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h6></a></h6>
                                </div>
                            </div>
                            <div class="widget widget_check_availability widget-1">
                                <h4 class="widget-title"></h4>
                                <div class="check_availability">
                                  
                                    <div class="check_availability-field">
                                        <label>Planning Date</label>
                                        <div class="input-group date" data-date-format="dd-mm-yyyy" id="datepicker1">
                                            <input class="form-control wrap-box" type="text" placeholder="Arrival Date">
                                            <span class="input-group-addon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                                        </div>
                                    </div>
                                    <div class="check_availability-field">
                                         <label>Name</label>
										   <input class="form-control wrap-box" type="text" placeholder="Enter Your Name">
										    <span class="input-group-addon">
                                    </span></div>
									 <div class="check_availability-field">
                                         <label>Phone Number</label>
										   <input class="form-control wrap-box" type="text" placeholder="Enter Your Phone Number">
										    <span class="input-group-addon">
                                    </span></div>
									 <div class="check_availability-field">
                                         <label>Email-id</label>
										   <input class="form-control wrap-box" type="text" placeholder="Enter Your Email-id">
										    <span class="input-group-addon">
                                    </span></div>
									 <div class="check_availability-field">
                                         <label>Enter Your Message</label>
										 <textarea rows="4" cols="50" placeholder="Enter Message Here" style="width:100%; max-width:100%; box-sizing:border-box;"></textarea>
                                    </div>
                                    <div class="check_availability-field" style="margin-top: 12px;">
                                      <button type="button" class="check-availability-submit" style="width:100%; padding:12px 16px; background:linear-gradient(135deg, #C5A059 0%, #D4AF37 100%); color:#FFFFFF; border:none; border-radius:8px; font-weight:700; font-size:13px; letter-spacing:0.04em; cursor:pointer;">Check Availability via WhatsApp &rarr;</button>
                                      <div class="check-availability-feedback" role="status" aria-live="polite" style="display:none;"></div>
                                    </div>                              
                                    </div>
                            </div>
                            <!-- END / WIDGET CHECK AVAILABILITY -->
                        </div>
                                            </div>
                    <div class=" col-lg-9 col-md-8 col-sm-12 col-xs-12">
					<div class="tab-content">
    <div id="itinerary" class="tab-pane fade in active">
                       <div class="reservation_content">
                            <!-- RESERVATION ROOM -->
                            <div class="reservation-room">
                                <!-- ITEM -->
                                								<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#"> Arrival at Goa Arrival at Goa Airport and transfer to Hotel.. Check into the hotel and Overnight Stay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/267826059_5446430912053552_6218415571922955100_n.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>Goa is s ranked the best placed state by the Eleventh Finance Commission for its infrastructure and ranked on top for the best quality of life in India by the National Commission on Population based on the 12 Indicators. Vasco da Gama is the largest city and the historic city of Margao still exhibits the cultural influence of the Portuguese, who first landed in the early 16th century as merchants and conquered it soon thereafter. Goa is a former Portuguese colony existed for about 450 years until it was annexed by India in 1961. Renowned for its beaches, places of worship and world heritage architecture, Goa is visited by large numbers of international tourists every year. Goa has rich flora and fauna, owing to its location on the Western Ghats range, which is classified as a biodiversity hotspot&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">North Goa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/Candolim-Beach.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>After breakfast, proceed for half day sightseeing of North Goa. Visit beautiful and spectacular beaches, Aquada fort, Lighthouse, Sinquerim beach, Calangute Beach, Baga Beach, Anjuna Beach, Vagator Beach, Overnigth stay at Hotel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">SouthGoa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/1652178304_butterfly_beach.jpeg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>After breakfast, proceed for sightseeing of South Goa. Visit old Goa Church, Museum, Mangueshi Temple, Miramar Beach, Donapaula, Boat Cruise Jetty,Overnight stay.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">Return Home with Wonderful Memories&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/knocksense_2022-11_0dfbdafc-64ee-44b0-b4de-a6e9f4683ffb_A9E0F480_BA27_4085_A7FB_A6CD3F744F54.avif" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>Morning check out from the hotel, Transfer to Goa Airport-&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
															
							   <div class="reservation-room_item">  
                                    <div class="reservation-room_package">
									<br>
                                        <a data-toggle="collapse" href="#reservation-room_package-2" class="reservation-room_package-more collapsed">Show more package</a>
                                        <div class="reservation-room_package-content collapse" id="reservation-room_package-2">
                                            <!-- ITEM PACKAGE -->
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/1644401451_kashmir-tulip-sld1.jpg" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">KASHMIR TOU RAND  TULIP FESTIVAL&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p> 5 D / 4 N&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetails26ad') ?>?p_id='22%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/1_noCskj8yVY-c6RPmj6-j5w.jpg" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">LEH WITH NUBRA VALLEY - DISCOVER HIMALAYAS AND SINDHU RIVER&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p>7 D / 6 N&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetailse6d1') ?>?p_id='21%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/caption.jpg" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">SHIMLA-KULLU-MANALI&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p>10 DAYS 9 NIGHTS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetailsb3c5') ?>?p_id='20%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/goa-beaches-1.jpg" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">GOLDEN GOA&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p>4 D / 3 N&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetails3f28') ?>?p_id='19%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/bhutan-paro-taktsang-buddhist-temple-himalaya-THUMB-scaled.jpg" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">THE ECO TOURISM BHUTAN FLY IN FLY OUT  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p>8 DAY 7 NIGHTS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetails202b') ?>?p_id='18%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <div class="reservation-package_item">
                                                <div class="reservation-package_img">
                                                    <a href="#"><img src="adminpanel/public/news/2_12-sixteen_nine.avif" alt="#" class="img-responsive"></a>
                                                </div>
                                                <div class="reservation-package_text">
                                                    <h4><a href="#">ANDAMAN PACKAGE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h4>
                                                    <p> -5 D / 4 N&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                    <div class="reservation-package_book-price">
                                                        <p class="reservation-package_price">
                                                            <span class="amout">Rs.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span>
                                                        </p>
                                                        <a href="<?= dodla_url('holidaytourdetailsaf86') ?>?p_id='17%20%20%20%20%20%20'" class="btn btn-room">Book package</a>
                                                    </div>
                                                </div>
                                            </div>
                                                                                        <!-- END / ITEM PACKAGE -->  
                                        </div>
                                    </div>
                                </div>
                                <!-- END / ITEM --> 
                               </div>
                                <!-- END / ITEM -->
                            </div>
						</div>
						<div id="price" class="tab-pane fade">
						
						<div class=" bg-gray">
						
							
                            <div class="col-sm-10">
                                <div class="reservation-calendar_custom">
                                    <div class="reservation-calendar_title">
                                       
                                        <span class="reservation-calendar_year">Price Details</span>
                                       
                                    </div>
                                    <table class="reservation-calendar_tabel" style="border:1px solid #8E7037;">
                                          <tr>
										  <th class="thead">Hub</th>
										  <th class="thead"> For 1 person</th>
										  <th class="thead">Advance of	  
										  </th>						  
											</tr>
                                      <tr>
									  <th class="thead">Boarding-Vijayawada</th>
									  <td class="tbody">40,092//-</td>
									  <td class="tbody">10,006/-</td>
									  </tr>									
									</table>							
									
                                </div>
								 <div class="reservation-calendar_custom">
                                    <div class="reservation-calendar_title">
                                        <span class="reservation-calendar_year">Dates</span>
                                    </div>
									<table class="reservation-calendar_tabel" style="border:1px solid #8E7037;">
									 <tr>
									  <th class="thead">April</th>
									  <th class="thead">May</th>
									  </tr>
									  <tr style="height:auto">
									  <td class="tbody">April 2018</td>
									  <td class="tbody">May 2018</td>									 
									  </tr>
									</table>
                                </div>
                            </div>                           
                        </div>
						</div>
						
						
						<div id="gallery" class="tab-pane fade">
						<div class="gallery-content">
                    <div class="row">
                        <div class="gallery-isotope col-3">
                            <!-- ITEM SIZE -->
                            <div class="item-size "></div>
                            <!-- END / ITEM SIZE -->
							<div class="row">
                            <!-- ITEM -->
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/267826059_5446430912053552_6218415571922955100_n.jpg" data-littlelightbox-group="gallery" title=" Arrival at Goa Arrival at Goa Airport and transfer to Hotel.. Check into the hotel and Overnight Stay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/267826059_5446430912053552_6218415571922955100_n.jpg" class="img-responsive" alt=" Arrival at Goa Arrival at Goa Airport and transfer to Hotel.. Check into the hotel and Overnight Stay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title=" Arrival at Goa Arrival at Goa Airport and transfer to Hotel.. Check into the hotel and Overnight Stay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/Candolim-Beach.jpg" data-littlelightbox-group="gallery" title="North Goa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/Candolim-Beach.jpg" class="img-responsive" alt="North Goa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="North Goa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/1652178304_butterfly_beach.jpeg" data-littlelightbox-group="gallery" title="SouthGoa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/1652178304_butterfly_beach.jpeg" class="img-responsive" alt="SouthGoa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="SouthGoa&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/knocksense_2022-11_0dfbdafc-64ee-44b0-b4de-a6e9f4683ffb_A9E0F480_BA27_4085_A7FB_A6CD3F744F54.avif" data-littlelightbox-group="gallery" title="Return Home with Wonderful Memories&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/knocksense_2022-11_0dfbdafc-64ee-44b0-b4de-a6e9f4683ffb_A9E0F480_BA27_4085_A7FB_A6CD3F744F54.avif" class="img-responsive" alt="Return Home with Wonderful Memories&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Return Home with Wonderful Memories&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <!-- END / ITEM --> 
							</div>
							
							                       
                         
							
							
							
                        </div>
                    </div>
                </div>
						</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

        

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
