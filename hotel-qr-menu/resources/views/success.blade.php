@extends('layout')

@section('content')

<style>
.success-wrap {
    min-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.success-box {
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.circle {
    width: 80px;
    height: 80px;
    background: #28a745;
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pop 0.4s ease;
}
.check {
    width: 30px;
    height: 16px;
    border-left: 4px solid #fff;
    border-bottom: 4px solid #fff;
    transform: rotate(-45deg);
}
#confetti {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    z-index: 9999;
}
@keyframes pop {
    0% { transform: scale(0); }
    80% { transform: scale(1.15); }
    100% { transform: scale(1); }
}
</style>

<div class="success-wrap">
    <div class="success-box">
        <div class="circle">
            <div class="check"></div>
        </div>
        <h4>Order Placed Successfully 🎉</h4>
        <p>Please wait, your order is being prepared</p>
        <small>Redirecting to order status...</small>
    </div>
</div>
<canvas id="confetti"></canvas>
<meta http-equiv="refresh" content="3;url={{ route('order.status', $orderId) }}">
<script>
const canvas = document.getElementById('confetti');
const ctx = canvas.getContext('2d');

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}

resizeCanvas();
window.addEventListener('resize', resizeCanvas);

const confettiCount = 180;
const confetti = [];
const colors = ['#ff0a54', '#ffbe0b', '#3a86ff', '#06d6a0', '#8338ec'];

for (let i = 0; i < confettiCount; i++) {
    confetti.push({
        x: Math.random() * canvas.width,
        y: Math.random() * -canvas.height,
        r: Math.random() * 6 + 4,
        d: Math.random() * confettiCount,
        color: colors[Math.floor(Math.random() * colors.length)],
        tilt: Math.random() * 10 - 5
    });
}

let angle = 0;
let animation;

function drawConfetti() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    angle += 0.01;

    confetti.forEach(c => {
        ctx.beginPath();
        ctx.lineWidth = c.r;
        ctx.strokeStyle = c.color;
        ctx.moveTo(c.x, c.y);
        ctx.lineTo(c.x + c.tilt, c.y + c.tilt);
        ctx.stroke();

        c.y += Math.cos(angle + c.d) + 4;
        c.x += Math.sin(angle);

        if (c.y > canvas.height) {
            c.y = -10;
            c.x = Math.random() * canvas.width;
        }
    });

    animation = requestAnimationFrame(drawConfetti);
}

// Start
drawConfetti();

// Stop after 3 seconds
setTimeout(() => {
    cancelAnimationFrame(animation);
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}, 3000);

// setTimeout(() => {
//     window.location.href = "/menu";
// }, 3000);

</script>


@endsection
