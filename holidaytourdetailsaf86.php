<?php
$pageTitle       = 'ANDAMAN PACKAGE — Dodla\'s Tours & Travels';
$pageDescription = 'ANDAMAN PACKAGE - Authentic pilgrimage yatra and holiday tour package by Dodla\'s Tours & Travels, Vijayawada. Established 1962.';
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
        <h1 class="inner-banner-title">ANDAMAN PACKAGE</h1>
        <p class="inner-banner-desc">Six decades of devotion, authentic itineraries, and trusted service under the stewardship of Dodla's Tours &amp; Travels.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <a href="<?= dodla_url('holidaytours') ?>">Holiday Tours</a>
          <span>/</span>
          <span>ANDAMAN PACKAGE</span>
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
      <span style="font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#D4AF37; font-weight:700;">Andaman Islands Package</span>
      <div style="margin: 12px 0 8px; font-family:var(--font-serif); font-size:28px; font-weight:800; color:#FFFFFF;">
        <span style='font-size:14px;'>Contact for Price</span>
      </div>
      <div style="font-size:12.5px; color:#D8C5AE; margin-bottom:16px;">
        <svg width="12" height="12" viewBox="0 0 24 24" style="vertical-align:middle; margin-right:4px;"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="#D4AF37" stroke-width="2" fill="none"/></svg>
        Available Seasons
      </div>
      <a href="<?= dodla_url('contact') ?>" style="display:block; text-align:center; background:#C5A059; color:#FFFFFF; padding:11px; border-radius:8px; font-weight:700; font-size:13px; text-decoration:none; letter-spacing:0.05em; margin-bottom:10px;">
        &#9993; Send Enquiry
      </a>
      <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla%27s%20Tours%2C%20I%20want%20to%20book%20holidaytourdetailsaf86" target="_blank" rel="noopener noreferrer" style="display:flex; align-items:center; justify-content:center; gap:7px; background:#25D366; color:#FFFFFF; padding:10px; border-radius:8px; font-weight:700; font-size:13px; text-decoration:none;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="#fff"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m4.52 13.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
        WhatsApp Enquiry
      </a>
    </div>
                                                  <div class="sidebar"> 
							<div class="reservation-room-selected ">
                                <div class="reservation-room-seleted_current bg-blue">
                                    <h6><a href="#"><h6>ANDAMAN PACKAGE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</h6></a></h6>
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
                                    <h2 class="reservation-room_name"><a href="#">Day 1 Arrive Port Blair - Local   Arrival at Port Blair. Upon arrival, transfer to Hotel. Later proceed for sightseeing tour. Visit Samudrika Museum , Fisheries Aquarium, the famous Cellular Jail, and Sound and light show at Cellular Jail, where the heroic saga of the Indian freedom struggle is brought alive. Overnight stay at Hotel.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/andaman-and-nicobar-islands-0-804x478.jpeg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>Port Blair is the largest town in Andaman district of Nicobar Islands, a union territory of India. Town lies on the east coast of South Andaman Island and is the main entry point to the beautiful islands. Port Blair is the headquarters for the South Andaman, and the local administrative sub-division. It is home to several museums and a major base for the Indian Navy and Indian Air force. Port Blair is famous for the historic Cellular Jail and other little islands. In 1789 the government of Bengal established a penal colony on Chatham Island in the southeast bay of Great Andaman, named Port Blair to honor Lieutenant Archibald Blair, who was employed in India, during British Rule.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">Day 2 05:30 Hrs Port Blair - Havelock Island - Port Blair   after breakfast proceed to Havelock Island Departure by Cruise from Port Blair to Havelock Island and visit Radha Nagar Beach. Evening Back to Port Blair, Overnight stay at Port Blair.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/Havelock-Island.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>Havelock Island
Havelock Island is the largest of the islands which comprise Ritchie's Archipelago a chain of islands to the east of Great Andaman. Havelock is situated 57 km North East of Port Blair. The island is named after Henry Havelock, a general from British India. The island's current population consists of Bengali settlers and is one of the few places that the administration of the Andaman and Nicobar Islands has permitted and encouraged development of tourism, with a focus on promoting eco-tourism.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">Day 3 04:00 Hrs Port Blair - Red Skin island or Joully Bay - Port Blair After breakfast Proceed to Red Skin Island OR Joully Bay Island. Evening return to Port Blair. Overnight stay at Hotel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/642442c89cb8f114_barren_island.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>

(Jolly Buoy Island
Jolly Buoy Island is very for under water corals and the pristine clear beach. Snorkeling and scuba diving are available for tourists, here. To reach Jolly Buoy Island people have to come to Wandoor beach, which is 30 Kms from Port Blair by road. This route is same for visiting Red Skin Island, located at Mahatma Gandhi National park. Jolly buoy is a no man's land as it is just like an end of the world place. Surrounding the Jolly buoy island there are other islands with thick forests where people can enjoy the running sea views.)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">Day 4 08:30 Hrs Port Blair - Two Islands - Port Blair&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/two-islands-andrew-dinh.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>Two Islands Tour Departure to North Bay (place for coral snorkelling and swimming), Ross Islands from where the britishers governed the entire Andaman & Nicobar Islands prior to India's Independence later back to hotel, overnight stay.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                           </div>                                      
                                        <div class="clear"></div>
                                        <br>                                           
                                    </div>                                   
                                </div>  
																<div class="reservation-room_item">
                                    <h2 class="reservation-room_name"><a href="#">Day 5 Transfer To Airport&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></h2>
                                     <div class="reservation-room_img">
                                         <a href="#"><img src="adminpanel/public/news/Veer-Savarkar-International-Airport-cover.jpg" alt="#" class="img-responsive"></a>
                                     </div>
                                    <div class="reservation-room_text">
                                        <div class="reservation-room_desc">
                                            <p>After Breakfast Checkout From The Hotel, Transfer To Airport For Onwards Journey&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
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
                                        <a class="lightbox " href="adminpanel/public/news/andaman-and-nicobar-islands-0-804x478.jpeg" data-littlelightbox-group="gallery" title="Day 1 Arrive Port Blair - Local   Arrival at Port Blair. Upon arrival, transfer to Hotel. Later proceed for sightseeing tour. Visit Samudrika Museum , Fisheries Aquarium, the famous Cellular Jail, and Sound and light show at Cellular Jail, where the heroic saga of the Indian freedom struggle is brought alive. Overnight stay at Hotel.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/andaman-and-nicobar-islands-0-804x478.jpeg" class="img-responsive" alt="Day 1 Arrive Port Blair - Local   Arrival at Port Blair. Upon arrival, transfer to Hotel. Later proceed for sightseeing tour. Visit Samudrika Museum , Fisheries Aquarium, the famous Cellular Jail, and Sound and light show at Cellular Jail, where the heroic saga of the Indian freedom struggle is brought alive. Overnight stay at Hotel.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Day 1 Arrive Port Blair - Local   Arrival at Port Blair. Upon arrival, transfer to Hotel. Later proceed for sightseeing tour. Visit Samudrika Museum , Fisheries Aquarium, the famous Cellular Jail, and Sound and light show at Cellular Jail, where the heroic saga of the Indian freedom struggle is brought alive. Overnight stay at Hotel.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/Havelock-Island.jpg" data-littlelightbox-group="gallery" title="Day 2 05:30 Hrs Port Blair - Havelock Island - Port Blair   after breakfast proceed to Havelock Island Departure by Cruise from Port Blair to Havelock Island and visit Radha Nagar Beach. Evening Back to Port Blair, Overnight stay at Port Blair.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/Havelock-Island.jpg" class="img-responsive" alt="Day 2 05:30 Hrs Port Blair - Havelock Island - Port Blair   after breakfast proceed to Havelock Island Departure by Cruise from Port Blair to Havelock Island and visit Radha Nagar Beach. Evening Back to Port Blair, Overnight stay at Port Blair.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Day 2 05:30 Hrs Port Blair - Havelock Island - Port Blair   after breakfast proceed to Havelock Island Departure by Cruise from Port Blair to Havelock Island and visit Radha Nagar Beach. Evening Back to Port Blair, Overnight stay at Port Blair.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/642442c89cb8f114_barren_island.jpg" data-littlelightbox-group="gallery" title="Day 3 04:00 Hrs Port Blair - Red Skin island or Joully Bay - Port Blair After breakfast Proceed to Red Skin Island OR Joully Bay Island. Evening return to Port Blair. Overnight stay at Hotel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/642442c89cb8f114_barren_island.jpg" class="img-responsive" alt="Day 3 04:00 Hrs Port Blair - Red Skin island or Joully Bay - Port Blair After breakfast Proceed to Red Skin Island OR Joully Bay Island. Evening return to Port Blair. Overnight stay at Hotel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Day 3 04:00 Hrs Port Blair - Red Skin island or Joully Bay - Port Blair After breakfast Proceed to Red Skin Island OR Joully Bay Island. Evening return to Port Blair. Overnight stay at Hotel&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/two-islands-andrew-dinh.jpg" data-littlelightbox-group="gallery" title="Day 4 08:30 Hrs Port Blair - Two Islands - Port Blair&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/two-islands-andrew-dinh.jpg" class="img-responsive" alt="Day 4 08:30 Hrs Port Blair - Two Islands - Port Blair&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Day 4 08:30 Hrs Port Blair - Two Islands - Port Blair&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
                                        <p>CoralIsland</p>
                                    </div>
                                </div>
                            </div>
                                                        <div class="item-isotope suite dining ">
                                <div class="wrap-box-1">
                                    <div class="box-img">
                                        <a class="lightbox " href="adminpanel/public/news/Veer-Savarkar-International-Airport-cover.jpg" data-littlelightbox-group="gallery" title="Day 5 Transfer To Airport&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;">
                                            <img src="adminpanel/public/news/Veer-Savarkar-International-Airport-cover.jpg" class="img-responsive" alt="Day 5 Transfer To Airport&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" title="Day 5 Transfer To Airport&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"></a>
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
