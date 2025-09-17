<x-layout> 
    <div class="container-fluid">
  <div class="row">
    <div class="row">
        <h2 class="text-center mt-5">I NOSTRI ARTICOLI</h2>
       </div>
       @foreach($articles as $article)
       <div class="col-12 col-md-6">
         <x-card 
          
         :article="$article"
         name="{{$article['name']}}"
         cost="{{$article['cost']}}"
         genre="{{$article['genre']}}"
         
         />
         
       </div>

       @endforeach
  </div>
</div>

</x-layout>