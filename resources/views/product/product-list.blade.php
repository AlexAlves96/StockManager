@extends('layouts.layout')
@section('content')

    <style>
        .adjust-a {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .adjust-b {
            text-align: center;
        }

        .adjust-c {
            vertical-align: middle;
        }
    </style>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="row adjust-a">
                    <div class="col adjust-a">
                        <h2>Lista de Produtos</h2>
                    </div>
                    <div class="col">
                        <div class="row" style=" display:flex; align-items:center">
                            <div class="col-md-6">
                                <form class="d-flex" role="search" action="{{ route('product.index')}}" method="GET"
                                    style="margin: 0;">
                                    @csrf
                                    <input class="form-control me-7" name="search" type="search" placeholder="Search"
                                        aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Procurar</button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <div class="row"
                                    style="display: flex; gap: 8px; align-items: center; justify-content: center">
                                    <a href="{{ route('product.trashed')}}" class="float-end btn btn-warning"
                                        style="width: 100px;">Deletar</a>
                                    <a href="/create-product" class="float-end btn btn-success"
                                        style="width: 100px;">Novo</a>
                                </div>
                            </div>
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
                    <tr class="adjust-b">
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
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
                            <tr class="adjust-b">
                                <th class="adjust-c" scope="row">{{ $loop->iteration }}</th>
                                <td class="adjust-c">{{ str($product->name)->words(2)}}</td>
                                <td class="adjust-c">{{ $product->category->name }}</td>
                                <td class="adjust-c">{{ $product->quantity}}</td>
                                <td class="adjust-c">{{ $product->price}}</td>
                                <td class="adjust-c">{{ $product->status}}</td>
                                <td class="adjust-c">{{ str($product->description)->words(5)}}</td>
                                <td class="adjust-a" style="gap: 3px; justify-content: center;">
                                    <a href="{{ route('product.edit', $product->id) }} " class="btn btn-primary btn-sm">Editar</a>
                                    <a href="{{ route('product.show', $product->id) }} " class="btn btn-success btn-sm">Exibir</a>
                                    <form class="adjust-a" action="{{ route('product.destroy', $product->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('Você tem certeza?')"
                                            class="btn btn-sm btn-danger">Deletar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center">Nenhuma Informação Encontrada!</td>
                        </tr>
                    @endif

                </tbody>
            </table>
            {{ $products->links() }}
        </div>
    </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>