# Cookie for webman

## 使用

用法和tp的类似

```php
use tpcookie\Cookie;

Cookie::set('name', 'value', 3600);//设置cookie,3600秒后过期
Cookie::get('name');//获取cookie
Cookie::delete('name');//删除cookie
Cookie::has('name');//判断cookie是否存在

$option = ['expire'=>3600, 'path'=>'/', 'domain'=>'', 'secure'=>false, 'httponly'=>false, 'samesite'=>''];
Cookie::set('name', 'value', $option);//option为数组
```

助手函数

```php

//`cookie()` 或 `tp_cookie()`

function tp_cookie(string $name, $value = '', $option = null){
    //
}

```

```php
tp_cookie('name', 'value', 3600);//设置cookie,3600秒后过期
tp_cookie('name');//获取cookie
tp_cookie('name', null);//删除cookie
tp_cookie('?name');//判断cookie是否存在

tp_cookie('name', 'value', $option);//option为数组
```
