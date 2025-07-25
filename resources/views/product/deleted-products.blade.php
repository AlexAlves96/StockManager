@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h2>Lista de Produtos</h2>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-6">
                                <form class="d-flex" role="search" action="{{ route('product.trashed')}}" method="GET">
                                    @csrf
                                    <input class="form-control me-2" name="search" type="search" placeholder="Search"
                                        aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Procurar</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('product.index')}}" class="float-end btn btn-warning">Ver Todos os Produtos</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @if (Session::has('success'))
                <span class="alert alert-success p-2">{{ Session::get('success')}}</span>
            @endif
            @if (Session::has('error'))
                <span>{{ Session::get('error')}}</span>
            @endif
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nome do Produto</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Quantidade</th>
                            <th scope="col">Preço</th>
                            <th scope="col">Status</th>
                            <th scope="col">Descrição</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($products) > 0)
                            @foreach ($products as $product)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $product->name}}</td>
                                    <td>{{ $product->category->name }}</td>
                                    <td>{{ $product->quantity}}</td>
                                    <td>{{ $product->price}}</td>
                                    <td>{{ $product->status}}</td>
                                    <td>{{ $product->description}}</td>
                                    <td><a href="{{ route('trashed.show', $product->id) }} " class="btn btn-success btn-sm">Exibir</a>
                                    <td>
                                        <form action="{{ route('product.restore', $product->id) }}" method="POST"
                                            style="display:inline-block">
                                            @csrf @method('PUT')
                                            <button onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-info">Restaurar</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('product.delete', $product->id) }}" method="POST"
                                            style="display:inline-block">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')"
                                                class="btn btn-sm btn-danger">Deletar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">Nenhuma informação encontrada!</td>
                            </tr>
                        @endif

                    </tbody>
                </table>
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection