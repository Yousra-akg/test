<!DOCTYPE html>
<html>
<head>
    <title>Shopping List</title>
</head>
<body>

<h2>Ajouter un produit</h2>

<form method="POST" action="/products">
    @csrf
    <input type="text" name="name" placeholder="Nom du produit">
    <input type="number" name="quantity" placeholder="Quantité">
    <button type="submit">Ajouter</button>
</form>

<hr>

<h2>Liste des produits</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Nom</th>
        <th>Quantité</th>
        <th>Action</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->quantity }}</td>
        <td>
            <form method="POST" action="/products/{{ $product->id }}">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
