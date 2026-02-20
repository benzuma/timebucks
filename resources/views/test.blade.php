<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>


    <div id="player"></div>
    <script src="https://www.youtube.com/iframe_api"></script>
    <script>
        const videoId = "nvpkLoslDys"; // extract from link

        let player;

        function onYouTubeIframeAPIReady() {
            player = new YT.Player('player', {
                videoId,
                events: {
                    onReady: () => {
                        const seconds = player.getDuration(); // ✅ duration in seconds
                        const minutes = seconds / 60;
                        alert(`Video duration: ${minutes.toFixed(2)} minutes (${seconds} seconds)`);
                        console.log({
                            seconds,
                            minutes
                        });
                        // POST seconds to your Laravel endpoint if you want
                    }
                }
            });
        }
    </script>
</body>

</html>
