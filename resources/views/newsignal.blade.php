<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
       
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

      
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
      <div class="container mt-5" >
        <div class="col-md-8 offset-2">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 style="text-align: center;font-weight: bold;">Post Signals</h1>
                        <a href="{{ url('signal.index') }}" class="btn btn-secondary" style="font-size: 22px;">Back</a>
                    </div> 
                </div>
                <div class="card-body">
                  <form action=" /signals" method="POST" enctype="multipart/form-data">

                       @csrf
                      <div class="mb-3">
   <label for="pair_name" class="form-label">Pair Name</label>
   <input type="text" class="form-control" id="pair_name" name="pair_name" required>
   @error('pair_name')
       <div class="alert alert-danger">{{ $message }}</div>
   @enderror
</div>

                         <div class="mb-3">
                           <label for="image" class="form-label">Image</label>
                           <input type="file" class="form-control" id="image" name="image" required>
                           @error('image')
                               <div class="alert alert-danger">{{ $message }}</div>
                           @enderror
                       </div>

                       <div class="mb-3">
                           <label for="entry_range" class="form-label">Entry Range</label>
                           <input type="text" class="form-control" id="entry_range" name="entry_range" required>
                           @error('entry_range')
                               <div class="alert alert-danger">{{ $message }}</div>
                           @enderror
                       </div>

                         <div class="mb-3">
                           <label for="take_profit" class="form-label">Take Profit</label>
                           <input type="text" class="form-control" id="take_profit" name="take_profit" required>
                           @error('take_profit')
                               <div class="alert alert-danger">{{ $message }}</div>
                           @enderror
                       </div>

                        <div class="mb-3">
                           <label for="stop_loss" class="form-label">Stop Loss</label>
                           <input type="text" class="form-control" id="stop_loss" name="stop_loss" required>
                           @error('stop_loss')
                               <div class="alert alert-danger">{{ $message }}</div>
                           @enderror
                       </div>
                       <div class="mb-3">
                           <label for="description" class="form-label">Description</label>
                           <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                           @error('description')
                               <div class="alert alert-danger">{{ $message }}</div>
                           @enderror
                       </div>
                       <button style="font-size: 22px;font-weight: bold;" type="submit" class="btn btn-primary form-control">Post Signal</button>
                   </form>
                    
                </div>
            </div>
        </div>
      </div>
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
