<div class="tf-grid-layout md-col-2">
    @foreach($about_structs as $about_struct)
    <div class="box">
        <h4 class="title d-flex gap_12 align-items-center mb_20">
            <i class="icon-Crown"></i>{{ $about_struct->title}}
        </h4>
        <p class="mb_8">
          {!! $about_struct->text !!}
        </p>
        
    </div>
    @endforeach
</div>