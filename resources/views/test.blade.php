@component('layouts.app')
    <div class=" pt-20"> {{ auth()->user()->account->countdown_time }} </div>


    <span data-countdown='{{ auth()->user()->account->countdown_time }}'> </span>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('[data-countdown]').each(function() {
                var $this = $(this),
                    finalDate = $(this).data('countdown');
                $this.countdown(finalDate, function(event) {
                    console.log(event.offset.days, event.offset.hours, event.offset.minutes, event
                        .offset.seconds)

                    if (event.offset.days) {
                        $this.html(event.strftime('%DDays %HHours %MMins %SSecs'));
                    } else if (event.offset.hours) {
                        $this.html(event.strftime('%HHours %MMins %SSecs'));
                    } else if (event.offset.minutes) {
                        $this.html(event.strftime('%MMins %SSecs'));
                    } else if (event.offset.seconds) {
                        $this.html(event.strftime('%SSecs'));
                    } else if (!event.offset.seconds) {
                        $this.html(event.strftime('Soon'));
                    }
                });
            });
        })
    </script>
@endcomponent
