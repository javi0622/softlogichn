<section id="technologies" class="py-20 bg-gray-50 overflow-hidden">
    <div class="w-full">
        <div class="max-w-7xl mx-auto px-4 mb-16">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">{{ __('messages.technologies') }}</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    {{ __('messages.technologies_subtitle') }}
                </p>
            </div>

            <div class="relative py-16 w-full">
                <div id="infiniteCarousel" class="flex items-center space-x-8 select-none">
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/html.png') }}" alt="HTML"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/css3.png') }}" alt="CSS3"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/js4.png') }}" alt="JavaScript"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/php2.png') }}" alt="PHP"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/lara4.png') }}" alt="Laravel"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/centos.png') }}" alt="CentOS"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/mysql.png') }}" alt="MySQL"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/oracle.png') }}" alt="Oracle"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/post2.png') }}" alt="PostgreSQL"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/react-native.png') }}" alt="React Native"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/tailwind.png') }}" alt="Tailwind"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/react.png') }}" alt="React"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/filament.webp') }}" alt="Filament"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                    <div
                        class="carousel-item shrink-0 w-35 h-35 bg-white rounded-2xl shadow-lg p-5 flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/tech/aws.png') }}" alt="AWS"
                            class="w-full h-full object-contain pointer-events-none">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('infiniteCarousel');
        const items = document.querySelectorAll('.carousel-item');
        const itemWidth = 96 + 32;

        let isDragging = false;
        let startPosition = 0;
        let currentTranslate = 0;
        let prevTranslate = 0;
        let animationID;
        let autoSlideInterval;
        let velocity = 0;
        let lastTime = 0;
        let lastTranslate = 0;

        function duplicateItems() {
            const itemsArray = Array.from(items);
            itemsArray.forEach(item => {
                const clone = item.cloneNode(true);
                carousel.appendChild(clone);
            });
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(() => {
                if (!isDragging) {
                    currentTranslate -= 0.5;
                    updateCarousel();
                }
            }, 16);
        }

        function startDrag(e) {
            isDragging = true;
            startPosition = getPositionX(e);
            carousel.style.cursor = 'grabbing';
            clearInterval(autoSlideInterval);
            lastTime = performance.now();
            lastTranslate = currentTranslate;
            animationID = requestAnimationFrame(animation);
            e.preventDefault();
        }

        function drag(e) {
            if (!isDragging) return;
            const currentPosition = getPositionX(e);

            const sensitivity = 0.2;

            currentTranslate = prevTranslate + (currentPosition - startPosition) * sensitivity;

            const currentTime = performance.now();
            const deltaTime = currentTime - lastTime;
            if (deltaTime > 0) {
                velocity = (currentTranslate - lastTranslate) / deltaTime;
                lastTranslate = currentTranslate;
                lastTime = currentTime;
            }
        }

        function endDrag() {
            if (!isDragging) return;
            isDragging = false;
            carousel.style.cursor = 'grab';
            cancelAnimationFrame(animationID);

            applyMomentum();
            startAutoSlide();
        }

        function applyMomentum() {
            if (Math.abs(velocity) > 0.1) {
                const decay = 0.95;
                const momentum = () => {
                    currentTranslate += velocity * 10;
                    velocity *= decay;
                    updateCarousel();

                    if (Math.abs(velocity) > 0.1) {
                        requestAnimationFrame(momentum);
                    }
                };
                momentum();
            }
        }

        function getPositionX(e) {
            return e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
        }

        function animation() {
            updateCarousel();
            if (isDragging) requestAnimationFrame(animation);
        }

        function updateCarousel() {

            const totalWidth = items.length * itemWidth;
            if (Math.abs(currentTranslate) > totalWidth) {
                currentTranslate = currentTranslate % totalWidth;
            }

            carousel.style.transform = `translateX(${currentTranslate}px)`;
            prevTranslate = currentTranslate;
        }


        function preventImageDrag(e) {
            e.preventDefault();
        }


        carousel.addEventListener('mousedown', startDrag);
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', endDrag);

        carousel.addEventListener('touchstart', startDrag, {
            passive: false
        });
        document.addEventListener('touchmove', drag, {
            passive: false
        });
        document.addEventListener('touchend', endDrag);


        const images = document.querySelectorAll('img');
        images.forEach(img => {
            img.addEventListener('dragstart', preventImageDrag);
            img.addEventListener('mousedown', preventImageDrag);
        });


        duplicateItems();
        startAutoSlide();
        carousel.style.cursor = 'grab';


        carousel.style.userSelect = 'none';
        carousel.style.webkitUserSelect = 'none';
    });
</script>
