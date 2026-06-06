
<h1 class="page-header">

    تمامی محصولات
</h1>

<h3 class="bg-success"><?php display_message(); ?></h3>
<table class="table table-hover">


    <thead>

      <tr>
           <th>آیدی محصول</th>
           <th>تصویر</th>
           <th>اسم محصول</th>
           <th>دسته بندی</th>
           <th>قیمت</th>
           <th>تعداد</th>
           <th></th>
      </tr>
    </thead>
    <tbody>
    <?php get_products_in_admin() ?>
  </tbody>
</table>
