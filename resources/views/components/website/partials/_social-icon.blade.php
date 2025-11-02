<ul id=" " class="social-sec" style="transform: translate(15%, 100%)">
  <li class="Icon call">
    <a href="tel:{{ $fullPhone }}" target="_blank "
      ><i class="fa fa-phone"></i
    ></a>
  </li>
  <li class="Icon whatsapp">
    <a href="https://wa.me/{{ config('settings.site_whatsapp') }}" target="_blank "
      ><i class="fab fa-whatsapp"></i
    ></a>
  </li>
  @if(config('settings.site_tiktok'))
  <li class="Icon tiktok">
    <a href="{{ config('settings.site_tiktok') }}" target="_blank "><i class="fab fa-tiktok"></i></a>
  </li>
  @endif
   </ul>