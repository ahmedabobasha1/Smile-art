<div class="banner-2">
  
   <div class="parallaxie" style='background: url({{ $banner_section->image_path }})'>
       <div class="content">
           <div class="wrap d-flex flex-column">
             @foreach ($counters as $counter)
                   <div class="tf-box-icon style-1">
                       <div class="heading d-flex justify-content-between mb_19">
                           <div class="counter-item style-default">
                               <div class="counter-number">
                                   <h2 class="odometer" data-number="{{ $counter->value }}">{{ $counter->value }}</h2>
                               </div>
                           </div>
                           <div class="icon">
                               <i class="icon-BuildingOffice"></i>
                           </div>
                       </div>
                       <h6 class="text_secondary-color sub">{{ $counter->title }}</h6>
                   </div>
                   
                   @endforeach
           </div>
       </div>
   </div>
</div>