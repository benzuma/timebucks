@component('layouts.app')
    <div class=" pt-20"> {{ auth()->user()->account->countdown_time }} </div>


    <span data-countdown='{{ auth()->user()->account->countdown_time }}'> </span>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('[data-countdown]').each(function() {
                var $this = $(this),
                    finalDate = $(this).data('countdown');
                $this.countdown(finalDate, function(event) {
                    $this.html(event.strftime('%DDays %HHours %MMins %SSecs'));
                });
            });
        })
    </script>
@endcomponent
