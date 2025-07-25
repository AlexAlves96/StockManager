@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                Editar Produto
            </div>
            <div class="card-body">
                <form action="{{ route('product.update',$id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @include('product.form')

                    <button type="submit" class="btn btn-primary">Atualizar</button>
                    <a href="{{ route('product.index')}}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>

    </div>

@endsection