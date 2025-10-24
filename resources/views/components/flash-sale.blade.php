<div class="">
  

    <div class="grid md:grid-cols-4 grid-cols-2 gap-5">
        @foreach ($product_list as $product_row)
            <x-product-card :productRow="$product_row" />
        @endforeach
    </div>

   
</div>
