(function($) {
  'use strict';
  $(function() {
    var body = $('body');
    var contentWrapper = $('.content-wrapper');
    var scroller = $('.container-scroller');
    var footer = $('.footer');
    var sidebar = $('.sidebar');

    //Add active class to nav-link based on url dynamically
    //Active class can be hard coded directly in html file also as required

    function addActiveClass(element) {
      if (current === "") {
        //for root url
        if (element.attr('href').indexOf("index.html") !== -1) {
          element.parents('.nav-item').last().addClass('active');
          if (element.parents('.sub-menu').length) {
            element.closest('.collapse').addClass('show');
            element.addClass('active');
          }
        }
      } else {
        //for other url
        if (element.attr('href').indexOf(current) !== -1) {
          element.parents('.nav-item').last().addClass('active');
          if (element.parents('.sub-menu').length) {
            element.closest('.collapse').addClass('show');
            element.addClass('active');
          }
          if (element.parents('.submenu-item').length) {
            element.addClass('active');
          }
        }
      }
    }

    var current = location.pathname.split("/").slice(-1)[0].replace(/^\/|\/$/g, '');
    $('.nav li a', sidebar).each(function() {
      var $this = $(this);
      addActiveClass($this);
    })

    $('.horizontal-menu .nav li a').each(function() {
      var $this = $(this);
      addActiveClass($this);
    })

    //Close other submenu in sidebar on opening any

    sidebar.on('show.bs.collapse', '.collapse', function() {
      sidebar.find('.collapse.show').collapse('hide');
    });


    //Change sidebar and content-wrapper height
    applyStyles();

    function applyStyles() {
      //Applying perfect scrollbar
      if (!body.hasClass("rtl")) {
        if ($('.settings-panel .tab-content .tab-pane.scroll-wrapper').length) {
          const settingsPanelScroll = new PerfectScrollbar('.settings-panel .tab-content .tab-pane.scroll-wrapper');
        }
        if ($('.chats').length) {
          const chatsScroll = new PerfectScrollbar('.chats');
        }
        if (body.hasClass("sidebar-fixed")) {
          if($('#sidebar').length) {
            var fixedSidebarScroll = new PerfectScrollbar('#sidebar .nav');
          }
        }
      }
    }

    $('[data-toggle="minimize"]').on("click", function() {
      if ((body.hasClass('sidebar-toggle-display')) || (body.hasClass('sidebar-absolute'))) {
        body.toggleClass('sidebar-hidden');
      } else {
        body.toggleClass('sidebar-icon-only');
      }
    });

    //checkbox and radios
    $(".form-check label,.form-radio label").append('<i class="input-helper"></i>');

    //Horizontal menu in mobile
    $('[data-toggle="horizontal-menu-toggle"]').on("click", function() {
      $(".horizontal-menu .bottom-navbar").toggleClass("header-toggled");
    });
    // Horizontal menu navigation in mobile menu on click
    var navItemClicked = $('.horizontal-menu .page-navigation >.nav-item');
    navItemClicked.on("click", function(event) {
      if(window.matchMedia('(max-width: 991px)').matches) {
        if(!($(this).hasClass('show-submenu'))) {
          navItemClicked.removeClass('show-submenu');
        }
        $(this).toggleClass('show-submenu');
      }        
    })

    $(window).scroll(function() {
      if(window.matchMedia('(min-width: 992px)').matches) {
        var header = $('.horizontal-menu');
        if ($(window).scrollTop() >= 70) {
          $(header).addClass('fixed-on-scroll');
        } else {
          $(header).removeClass('fixed-on-scroll');
        }
      }
    });
  });

  // focus input when clicking on search icon
  $('#navbar-search-icon').click(function() {
    $("#navbar-search-input").focus();
  });

  var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
  var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl)
  })  
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })

function setHeaders(type) {
    const headers = {
        orders: [
            'Customer', 'Mobile', 'Receiver', 'Receiver Mobile',
            'Pickup', 'Drop', 'Order Type', 'Vehicle', 'Total'
        ],
        drivers: [
            'Driver Name', 'Mobile', 'Email', 'Username',
            'City', 'Online', 'Verification', 'Vehicle Type', 'Vehicle No'
        ],
        customers: [
            'Customer Name', 'Mobile', 'Email', 'Balance',
            'Role', 'Active', 'Created At', '-', '-'
        ]
    };
 
    $('#productTable thead tr:first th').each(function (i) {
        $(this).text(headers[type][i] ?? '-');
    });
}
var table = $('#productTable').DataTable({
    paging: true,
    searching: true,
    ordering: true,
    info: true,
    lengthChange: false,
    pageLength: 20
});
$('.dashboard-card').on('click', function (e) {
        e.preventDefault();   // 🚨 VERY IMPORTANT
        e.stopPropagation();
       
        let type = $(this).data('type');

        $.ajax({
            url: window.routes.dashboardFetch,
            type: "GET",
            data: { type: type },
            success: function (res) {

                table.clear();

                // ORDERS & OUTSTATION
                if (type === 'orders' || type === 'outstation') {
                    res.data.forEach(o => {
                        table.row.add([
                            (o.first_name ?? '-') + ' ' + (o.last_name ?? ''),
                            o.mobile_number ?? '-',
                            o.dropreceivername ?? '-',
                            o.dropreceiverphone ?? '-',
                            o.pickupFullAddress ?? '-',
                            o.dropoffFullAddress ?? '-',
                            o.typeOfOrder ?? '-',
                            o.vehicle ?? '-',
                            '₹' + (o.totalPrice ?? 0)
                        ]);
                    });
                }

                // DRIVERS
                else if (type === 'drivers') {
                    res.data.forEach(d => {
                        table.row.add([
                            d.first_name + ' ' + (d.last_name ?? ''),
                            d.mobile_number ?? '-',
                            d.email ?? '-',
                            d.username ?? '-',
                            d.city_of_operation ?? '-',
                            d.is_online ? 'Online' : 'Offline',
                            d.verification_status ?? '-',
                            d.vehicleType ?? '-',
                            d.vehicleNumber ?? '-'
                        ]);
                    });
                }

                // CUSTOMERS
                else if (type === 'customers') {
                    res.data.forEach(c => {
                        table.row.add([
                            c.first_name + ' ' + (c.last_name ?? ''),
                            c.mobile_number ?? '-',
                            c.email ?? '-',
                            '₹' + c.balance,
                            c.user_role ?? '-',
                            c.is_active ? 'Yes' : 'No',
                            c.created_at ?? '-',
                            '-', '-'
                        ]);
                    });
                }

                table.draw();

                // Optional smooth scroll
                document.getElementById('customerlistoption')
                    .scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

})(jQuery);

$(document).ready(function () {

    $('.dashboard-card').on('click', function () {
    
        let type = $(this).data('type');

        $.ajax({
            url: "{{ route('dashboard.fetch') }}",
            type: "GET",
            data: { type: type },
            beforeSend: function () {
                // Optional loader
                console.log('Loading ' + type + ' data...');
            },
            success: function (response) {

                if (response.success) {
                    renderTable(response.data);
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    function renderTable(data) {

        let rows = '';

        if (data.length === 0) {
            rows = `<tr>
                        <td colspan="9" class="text-center text-muted">
                            No data found
                        </td>
                    </tr>`;
        } else {
            data.forEach(item => {
                rows += `
                    <tr>
                        <td>${item.first_name ?? '-'} ${item.last_name ?? ''}</td>
                        <td>${item.mobile_number ?? '-'}</td>
                        <td>${item.dropreceivername ?? '-'}</td>
                        <td>${item.dropreceiverphone ?? '-'}</td>
                        <td>${item.pickupFullAddress ?? '-'}</td>
                        <td>${item.dropoffFullAddress ?? '-'}</td>
                        <td>${item.typeOfOrder ?? '-'}</td>
                        <td>-</td>
                        <td>₹${parseFloat(item.totalPrice ?? 0).toFixed(2)}</td>
                    </tr>
                `;
            });
        }

        $('#productTable tbody').html(rows);
    }

});