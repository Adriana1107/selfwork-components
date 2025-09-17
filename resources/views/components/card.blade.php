   <div class="col-12 col-md-6 vh-100 card-custom">
           <div class="card" style="width: 15rem;">
             <img src="{{$article['img']}}" class="card-img-top img-fluid" alt="...">
             <div class="card-body">
               <h5 class="card-title">{{$name}}</h5>
               <p class="card-text">{{$cost}}</p>
               <p class="card-text">{{$genre}}</p>
               <a href="{{route('articlesDetail', ['name'=>$article['name']])}}" class="btn btn-primary">vai al dettaglio</a>
               
             </div>
           </div>

       </div>
