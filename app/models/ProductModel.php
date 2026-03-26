<?php

class ProductModel
{
    public function getListProduct(){
        return [
            'Product 1', 'Product 2', 'Product 3', 'Product 4', 'Product 5'
        ];
    }

    public function getProductById($id){
        $list = [
            'Product 1', 'Product 2', 'Product 3', 'Product 4', 'Product 5'
        ];
        return $list[$id];
    }
}