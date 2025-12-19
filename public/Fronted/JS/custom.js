// $(document).ready(function () {
//     // Increment
//     $('.increment-btn').click(function () {
//         let input = $(this).siblings('.qty-input');
//         let value = parseInt(input.val()) || 1;
//         if (value < 10) input.val(value + 1);
//     });

//     // Decrement
//     $('.decrement-btn').click(function () {
//         let input = $(this).siblings('.qty-input');
//         let value = parseInt(input.val()) || 1;
//         if (value > 1) input.val(value - 1);
//     });

//     // Add to Cart
//     $('.addToCartBtn').click(function () {

//         let product_id = $(this).closest('.product_data').find('.prod_id').val();
//         let product_qty = $(this).closest('.product_data').find('.qty-input').val();

//         $.ajax({
//             method: "POST",
//             url: "/add-to-cart",
//             data: { product_id, product_qty },
//             headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

//             success: function (response) {
//                 Swal.fire(response.status);
//             },
//             error: function (xhr) {
//                 Swal.fire(xhr.responseJSON?.status || "Something went wrong");
//             }
//         });
//     });

//     // Delete Cart Item
//     $('.delete-cart-item').click(function (e) {
//         e.preventDefault();

//         let product_id = $(this).closest('.product_data').find('.prod_id').val();

//         $.ajax({
//             method: "POST",
//             url: "/delete-cart-item",
//             data: { product_id },
//             headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

//             success: function (response) {
//                 Swal.fire({
//                     title: response.status,
//                     // icon: "success",
//                     confirmButtonText: "OK"
//                 }).then(() => {
//                     location.reload();   // reload page after clicking OK
//                 });
//             }

//         });
//     });
//     $('.ChangeQuantity').click(function (e) {
//         e.preventDefault();

//         let product_id = $(this).closest('.product_data').find('.prod_id').val();
//         let product_qty = $(this).closest('.product_data').find('.qty-input').val();

//         data ={
//             'product_id':product_id,
//             'product_qty':product_qty,
//         }
//         $.ajax({
//             method: "POST",
//             url: "update-cart",
//             data: data,
//             // headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

//             success: function (response) {
//                 // Swal.fire({
//                 //     title: response.status,
//                 //     // icon: "success",
//                 //     confirmButtonText: "OK"
//                 // }).then(() => {
//                 //     location.reload();   // reload page after clicking OK
//                 // });
//                 alert(response)
//             }

//         });
//     });

// });





// $(document).ready(function () {

//     function updateTotal() {
//         let total = 0;
//         $('.product_data').each(function () {
//             let price = parseFloat($(this).find('.product-price-value').val());
//             let qty = parseInt($(this).find('.qty-input').val());
//             total += price * qty;
//         });
//         $('#total-price').text(total);
//     }

//     // Increment
//     $('.increment-btn').click(function () {
//         let input = $(this).siblings('.qty-input');
//         let value = parseInt(input.val()) || 1;
//         if (value < 10) {
//             input.val(value + 1).trigger('change');
//         }
//     });

//     // Decrement
//     $('.decrement-btn').click(function () {
//         let input = $(this).siblings('.qty-input');
//         let value = parseInt(input.val()) || 1;
//         if (value > 1) {
//             input.val(value - 1).trigger('change');
//         }
//     });

//     // Quantity Change
//     $('.qty-input').on('change', function () {
//         let product_id = $(this).closest('.product_data').find('.prod_id').val();
//         let product_qty = $(this).val();

//         $.ajax({
//             method: 'POST',
//             url: '/update-cart',
//             data: {
//                 product_id: product_id,
//                 product_qty: product_qty,
//                 _token: $('meta[name="csrf-token"]').attr('content')
//             },
//             success: function (response) {
//                 updateTotal();
//             }
//         });
//     });

// //    
//     // Add to Cart
//     $('.addToCartBtn').click(function (e) {
//         e.preventDefault();

//         let product_id = $(this).closest('.product_data').find('.prod_id').val();
//         let product_qty = $(this).closest('.product_data').find('.qty-input').val();

//         $.ajax({
//             method: "POST",
//             url: "/add-to-cart",
//             data: { 
//                 product_id: product_id, 
//                 product_qty: product_qty 
//             },
//             headers: { 
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
//             },

//             success: function (response) {
//                 Swal.fire({
//                     icon: "success",
//                     title: "Added to Cart!",
//                     text: response.status,
//                     timer: 1800,
//                     showConfirmButton: false
//                 });
//             },

//             error: function (xhr) {
//                 Swal.fire({
//                     icon: "error",
//                     title: "Oops!",
//                     text: xhr.responseJSON?.status || "Please login to continue",
//                     confirmButtonText: "OK"
//                 });
//             }
//         });
//     });

//     $('.addToWishlist').click(function (e) {
//     e.preventDefault();

//     let product_id = $(this).closest('.product_data').find('.prod_id').val();

//     $.ajax({
//         method: "POST",
//         url: "/add-to-wishlist",
//         data: { product_id: product_id },
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },

//         success: function (response) {
//             Swal.fire({
//                 icon: "success",
//                 title: "Added to Wishlist!",
//                 text: response.status,
//                 timer: 1800,
//                 showConfirmButton: false
//             });
//         },

//         error: function (xhr) {
//             Swal.fire({
//                 icon: "error",
//                 title: "Oops!",
//                 text: xhr.responseJSON?.status || "An error occurred",
//                 confirmButtonText: "OK"
//             });
//         }
//     });
// });

//     // Delete Cart Item
//     $('.delete-cart-item').click(function (e) {
//         e.preventDefault();
//         let product_id = $(this).closest('.product_data').find('.prod_id').val();

//         $.ajax({
//             method: "POST",
//             url: "/delete-cart-item",
//             data: {
//                 product_id: product_id,
//                 _token: $('meta[name="csrf-token"]').attr('content')
//             },
//             success: function (response) {
//                 Swal.fire({
//                     title: response.status,
//                     icon: "success",
//                     confirmButtonText: "OK"
//                 }).then(() => {
//                     location.reload();
//                 });
//             }
//         });
//     });

//     // Place Order SweetAlert
//     $("#placeOrderBtn").click(function (e) {
//         e.preventDefault();

//         Swal.fire({
//             title: "Confirm Order",
//             text: "Do you want to place this order?",
//             icon: "warning",
//             showCancelButton: true,
//             confirmButtonText: "Yes, Place Order",
//             cancelButtonText: "No"
//         }).then((result) => {
//             if (result.isConfirmed) {
//                 // Trigger form submit with HTML validation
//                 document.querySelector("form").requestSubmit();
//             }
//         });
//     });
//      $("#placeOrderBtn").click(function (e) {
//         e.preventDefault();

//         Swal.fire({
//             title: "Confirm Order",
//             text: "Do you want to place this order?",
//             icon: "warning",
//             showCancelButton: true,
//             confirmButtonText: "Yes, Place Order",
//             cancelButtonText: "No"
//         }).then((result) => {
//             if (result.isConfirmed) {

//                 // AJAX form submission
//                 let form = $("#checkoutForm");
//                 $.ajax({
//                     url: form.attr("action"),
//                     method: form.attr("method"),
//                     data: form.serialize(),
//                     success: function (response) {
//                         Swal.fire({
//                             icon: "success",
//                             title: "Order Placed!",
//                             text: "Your order has been placed successfully.",
//                         }).then(() => {
//                             // Redirect to homepage or orders page
//                             window.location.href = "/";
//                         });
//                     },
//                     error: function (xhr) {
//                         Swal.fire({
//                             icon: "error",
//                             title: "Oops!",
//                             text: "Something went wrong. Please try again.",
//                         });
//                     }
//                 });

//             }
//         });
//     });
// });


$(document).ready(function () {

    /* ----------------------------------------------------------
        UPDATE TOTAL PRICE
    ---------------------------------------------------------- */
    function updateTotal() {
        let total = 0;
        $('.product_data').each(function () {
            let price = parseFloat($(this).find('.product-price-value').val());
            let qty = parseInt($(this).find('.qty-input').val());
            total += price * qty;
        });
        $('#total-price').text(total);
    }

    /* ----------------------------------------------------------
        INCREMENT BUTTON
    ---------------------------------------------------------- */
    $(document).on("click", ".increment-btn", function () {
        let input = $(this).siblings('.qty-input');
        let value = parseInt(input.val()) || 1;
        if (value < 10) {
            input.val(value + 1).trigger('change');
        }
    });

    /* ----------------------------------------------------------
        DECREMENT BUTTON
    ---------------------------------------------------------- */
    $(document).on("click", ".decrement-btn", function () {
        let input = $(this).siblings('.qty-input');
        let value = parseInt(input.val()) || 1;
        if (value > 1) {
            input.val(value - 1).trigger('change');
        }
    });

    /* ----------------------------------------------------------
        QTY CHANGE -> UPDATE CART
    ---------------------------------------------------------- */
    $(document).on("change", ".qty-input", function () {
        let product_id = $(this).closest('.product_data').find('.prod_id').val();
        let product_qty = $(this).val();

        $.ajax({
            method: 'POST',
            url: '/update-cart',
            data: {
                product_id: product_id,
                product_qty: product_qty,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                updateTotal();
            }
        });
    });

    /* ----------------------------------------------------------
        ADD TO CART
    ---------------------------------------------------------- */
    $(document).on("click", ".addToCartBtn", function (e) {
        e.preventDefault();

        let product_id = $(this).data("product-id") ||
                         $(this).closest('.product_data').find('.prod_id').val();

        let product_qty = $(this).closest('.product_data').find('.qty-input').val() || 1;

        $.ajax({
            method: "POST",
            url: "/add-to-cart",
            data: { 
                product_id: product_id, 
                product_qty: product_qty 
            },
            headers: { 
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
            },

            success: function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Added to Cart!",
                    text: response.status,
                    timer: 1800,
                    showConfirmButton: false
                });
            },

            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Oops!",
                    text: xhr.responseJSON?.status || "Please login to continue",
                    confirmButtonText: "OK"
                });
            }
        });
    });

    /* ----------------------------------------------------------
        ADD TO WISHLIST
    ---------------------------------------------------------- */
    $(document).on("click", ".addToWishlist", function (e) {
        e.preventDefault();

        let product_id = $(this).closest('.product_data').find('.prod_id').val();

        $.ajax({
            method: "POST",
            url: "/add-to-wishlist",
            data: { product_id: product_id },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            success: function (response) {
                Swal.fire({
                    icon: "success",
                    title: "Added to Wishlist!",
                    text: response.status,
                    timer: 1800,
                    showConfirmButton: false
                });
            },

            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Oops!",
                    text: xhr.responseJSON?.status || "An error occurred",
                    confirmButtonText: "OK"
                });
            }
        });
    });



    /* ----------------------------------------------------------
        DELETE CART ITEM
    ---------------------------------------------------------- */
    $(document).on("click", ".delete-cart-item", function (e) {
        e.preventDefault();
        let product_id = $(this).closest('.product_data').find('.prod_id').val();

        $.ajax({
            method: "POST",
            url: "/delete-cart-item",
            data: {
                product_id: product_id,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                Swal.fire({
                    title: response.status,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    location.reload();
                });
            }
        });
    });

    /* ----------------------------------------------------------
        PLACE ORDER
    ---------------------------------------------------------- */
    $(document).on("click", "#placeOrderBtn", function (e) {
        e.preventDefault();

        Swal.fire({
            title: "Confirm Order",
            text: "Do you want to place this order?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Confirm",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {

                let form = $("#checkoutForm");

                $.ajax({
                    url: form.attr("action"),
                    method: form.attr("method"),
                    data: form.serialize(),

                    success: function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Order Placed!",
                            text: "Your order has been placed successfully."
                        }).then(() => {
                            window.location.href = "/";
                        });
                    },

                    error: function () {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Something went wrong. Please try again.",
                        });
                    }
                });

            }
        });
    });

});
$(document).on("click", ".delete-wishlist-item", function (e) {
    e.preventDefault();

    let wishlist_id = $(this).closest('.product_data').find('.wishlist_id').val();

    $.ajax({
        method: "POST",
        url: "/wishlist-remove",
        data: {
            wishlist_id: wishlist_id,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            Swal.fire({
                title: response.status,
                icon: "success",
                timer: 1500,
                showConfirmButton: false
            }).then(() => location.reload());
        },
        error: function(xhr){
            Swal.fire({
                icon: "error",
                title: "Error",
                text: xhr.responseJSON?.status || "Something went wrong",
            });
        }
    });
});
