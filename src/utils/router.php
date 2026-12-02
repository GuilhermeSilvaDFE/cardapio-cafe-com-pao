<?php 

class Router {


    public function post($callble){
          if (!($_SERVER["REQUEST_METHOD"] == "POST")) return;

          $callble();
    }

    public function get($callble){
          if (!($_SERVER["REQUEST_METHOD"] == "GET")) return;

          $callble();
    }

    public function delete($callble){
          if (!($_SERVER["REQUEST_METHOD"] == "DELETE")) return;

          $callble();
    }

    public function put($callble){
          if (!($_SERVER["REQUEST_METHOD"] == "PUT")) return;

          $callble();
    }

   

}