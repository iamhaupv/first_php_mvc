<?php

use core\Controller;

class Product extends Controller
{
    public $data = [];
    public function index(){
        echo "Danh sách sản phẩm";
    }
    // list product
    public function list_product(){
        $product = $this->model("ProductModel");
        $dataProduct = $product->getListProduct();

        $this->data['product_list'] = $dataProduct;

        $this->render('products/list', $this->data);
    }
    // product detail
    public function product_detail(){
        $this->render("products/detail");
    }
    // product by id
    public function get_product_by_id($id){
        $product = $this->model("ProductModel");
        $this->data['info'] = $product->getProductById($id);

        $this->render('products/detail', $this->data);
    }
}