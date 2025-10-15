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
      <div class="container-fluid mt-5" >
        <div class="col-md-12 ">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 style="text-align: center;font-weight: bold;">Signals list</h1>
                        <a href="{{ url('signals/create') }}" class="btn btn-primary">Add Signal</a>
                    </div> 
                </div>
                <div class="card-body">
                    <div
                        class="table-responsive"
                    >
                        <table
                            class="table table-primary"
                        >
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">pair name</th>
                                    <th scope="col">entry range</th>
                                    <th scope="col">take profit</th>
                                    <th scope="col">stop loss</th>
                                    <th scope="col">description</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                              @foreach ($signals as $signal)
                                <tr class="">
                                    <td scope="row">{{ $signal->id }}</td>
                                    <td>{{$signal->image}}</td>
                                    <td>{{ $signal->pair_name }}</td>
                                    <td>{{ $signal->entry_range }}</td>
                                    <td>{{ $signal->take_profit }}</td>
                                    <td>{{ $signal->stop_loss }}</td>
                                    <td>{{ $signal->description }}</td>
                                    
                                    <td>
                                        <a href="{{ url('signals/edit', $signal->id) }}" class="btn btn-outline-dark">edit</a>
                                       <form  class="d-inline" action="{{ url('signals/destroy', $signal->id) }}" method="POST">
                                           @csrf
                                           @method('DELETE')
                                           <button type="submit" class="btn btn-danger">delete</button>
                                       </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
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
