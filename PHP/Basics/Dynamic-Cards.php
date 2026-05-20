<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 max-w-7xl mx-auto">

    //Data Base Connection
    <?php require 'db.php'; ?>
  <?php

    // $api = [
    //   ["Wireless Headphones", "Premium noise-cancelling over-ear headphones with 40hr battery", 129.99, 15, "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400"],
    //   ["Mechanical Keyboard", "TKL RGB mechanical keyboard with Cherry MX switches", 89.99, 32, "https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?w=400"],
    //   ["USB-C Hub", "7-in-1 multiport adapter with 4K HDMI, PD charging, SD card", 49.99, 58, "https://images.unsplash.com/photo-1625895197185-efcec01cffe0?w=400"],
    //   ["Webcam 4K", "Ultra HD webcam with auto-focus and built-in ring light", 74.99, 20, "https://images.unsplash.com/photo-1587826080692-f439cd0b70da?w=400"],
    //   ["Mouse Pad XL", "Extended gaming mouse pad with anti-slip rubber base", 24.99, 100, "https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400"],
    // ];

    foreach ($api as $item) {

    ?>

      <div class="bg-white rounded-2xl overflow-hidden border border-gray-200 shadow-sm flex flex-col hover:shadow-md transition-shadow duration-200">
        <img src="<?php echo $item[4] ?>" alt="" class="w-full h-48 object-cover">

        <div class="p-4 flex flex-col flex-1 gap-2">

          <h2 class="text-sm font-semibold text-gray-900"><?php echo $item[0]; ?></h2>

          <p class="text-xs text-gray-500 flex-1 leading-relaxed"><?php echo $item[1]; ?></p>

          <div class="text-xs bg-blue-50 text-blue-700 font-medium px-2.5 py-1 rounded-full w-fit">
            In Stock · <?php echo $item[3]; ?>
          </div>

          <div class="flex items-center justify-between mt-auto pt-3 border-t border-gray-100">
            <span class="text-base font-bold text-gray-900">$<?php echo $item[2]; ?></span>

            <button class="bg-gray-900 hover:bg-gray-700 text-white text-xs font-medium px-4 py-2 rounded-lg transition-colors duration-150">
              Buy Now
            </button>
          </div>

        </div>
      </div>

    <?php
        }
    ?>

  </div>

</body>
</html>