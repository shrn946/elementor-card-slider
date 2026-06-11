jQuery(window).on('elementor/frontend/init', function() {
    elementorFrontend.hooks.addAction('frontend/element_ready/aura_motion_slider.default', function($scope) {
        const $container = $scope.find('.elementor-timed-cards-slider-container');
        const widgetId = $scope.data('id');
        const settings = $container.data('settings');
        const data = window['timedCardsSliderData_' + widgetId];

        if (!data || !data.length) return;

        const _sel = (selector) => $container.find(selector)[0];
        const _all = (selector) => $container.find(selector);

        let order = data.map((_, index) => index);
        let detailsEven = true;
        let isAnimating = false;
        let autoplayTimeout;

        // Dynamic settings
        const autoplaySpeed = settings.autoplay_speed || 8;
        let cardWidth = settings.card_width;
        let cardHeight = settings.card_height;
        const gap = 40;
        const numberSize = 50;
        const ease = "power3.inOut";

        // Update card sizes based on device
        function updateCardSizes() {
            const device = elementorFrontend.getCurrentDeviceMode();
            if (device === 'mobile') {
                cardWidth = settings.card_width_mobile;
                cardHeight = settings.card_height_mobile;
            } else if (device === 'tablet') {
                cardWidth = settings.card_width_tablet;
                cardHeight = settings.card_height_tablet;
            } else {
                cardWidth = settings.card_width;
                cardHeight = settings.card_height;
            }
        }

        function getCard(index) {
            return $container.find(`.card[data-index="${index}"]`)[0];
        }

        function getCardContent(index) {
            return $container.find(`.card-content[data-index="${index}"]`)[0];
        }

        function getSliderItem(index) {
            return $container.find(`.slide-numbers .item[data-index="${index}"]`)[0];
        }

        function init() {
            updateCardSizes();
            const [active, ...rest] = order;
            const detailsActive = $container.find(detailsEven ? ".details-even" : ".details-odd")[0];
            const detailsInactive = $container.find(detailsEven ? ".details-odd" : ".details-even")[0];

            const width = $container.width();
            const height = $container.height();
            const offsetTop = height - (cardHeight + 130);
            const offsetLeft = width - ( (cardWidth + gap) * 3 + 100 );

            // Reset positions
            gsap.set($container.find(".pagination"), {
                top: offsetTop + cardHeight + 30,
                left: 60,
                y: 50,
                opacity: 0,
                zIndex: 60,
            });

            gsap.set(getCard(active), {
                x: 0,
                y: 0,
                width: "100%",
                height: "100%",
                borderRadius: 0,
            });

            gsap.set(getCardContent(active), { x: 0, y: 0, opacity: 0 });
            
            // Populate initial details
            const activeDetailsObj = data[active];
            const $det = jQuery(detailsActive);
            $det.find('.text').text(activeDetailsObj.place);
            $det.find('.title-1').text(activeDetailsObj.title1);
            $det.find('.title-2').text(activeDetailsObj.title2);
            $det.find('.desc').text(activeDetailsObj.description);
            $det.find('.discover').attr('href', activeDetailsObj.btn_link.url).text(activeDetailsObj.btn_text);

            gsap.set(detailsActive, { opacity: 0, zIndex: 50, x: -100 });
            gsap.set(detailsInactive, { opacity: 0, zIndex: 45 });
            gsap.set(jQuery(detailsInactive).find('.text'), { y: 100 });

            gsap.set($container.find(".progress-sub-foreground"), {
                width: ($container.find(".progress-sub-background").width() / data.length) * (active + 1),
            });

            rest.forEach((i, index) => {
                const xPos = offsetLeft + index * (cardWidth + gap);
                gsap.set(getCard(i), {
                    x: xPos + 200,
                    y: offsetTop,
                    width: cardWidth,
                    height: cardHeight,
                    zIndex: 30,
                    opacity: 1
                });
                gsap.set(getCardContent(i), {
                    x: xPos + 200,
                    zIndex: 40,
                    opacity: 1
                });
                gsap.set(getSliderItem(i), { x: (index + 1) * numberSize, opacity: 1 });
            });

            gsap.set(getSliderItem(active), { x: 0, opacity: 1 });
            gsap.set($container.find(".indicator"), { x: -$container.width() });

            // Entrance animation
            const startDelay = 0.6;
            gsap.to($container.find(".cover"), {
                x: $container.width() + 100,
                duration: 0.5,
                delay: 0.5,
                ease,
                onComplete: () => {
                    startAutoplay();
                }
            });

            rest.forEach((i, index) => {
                const xPos = offsetLeft + index * (cardWidth + gap);
                gsap.to(getCard(i), {
                    x: xPos,
                    duration: 0.5,
                    delay: startDelay + 0.1 * index,
                    ease
                });
                gsap.to(getCardContent(i), {
                    x: xPos,
                    duration: 0.5,
                    delay: startDelay + 0.1 * index,
                    ease
                });
            });

            gsap.to($container.find(".pagination"), { y: 0, opacity: 1, duration: 0.5, ease, delay: startDelay });
            gsap.to(detailsActive, { opacity: 1, x: 0, duration: 0.5, ease, delay: startDelay });
        }

        function step(direction = 'next') {
            if (isAnimating) return;
            
            const isLoopEnabled = settings.loop_enabled === 'yes';
            const currentActiveIndex = order[0];
            
            if (!isLoopEnabled) {
                if (direction === 'next' && currentActiveIndex === data.length - 1) {
                    stopAutoplay();
                    return;
                }
                if (direction === 'prev' && currentActiveIndex === 0) {
                    return;
                }
            }

            isAnimating = true;
            stopAutoplay();

            if (direction === 'next') {
                order.push(order.shift());
            } else {
                order.unshift(order.pop());
            }

            detailsEven = !detailsEven;
            const detailsActive = $container.find(detailsEven ? ".details-even" : ".details-odd")[0];
            const detailsInactive = $container.find(detailsEven ? ".details-odd" : ".details-even")[0];

            const activeIndex = order[0];
            const activeData = data[activeIndex];
            const $det = jQuery(detailsActive);

            $det.find('.text').text(activeData.place);
            $det.find('.title-1').text(activeData.title1);
            $det.find('.title-2').text(activeData.title2);
            $det.find('.desc').text(activeData.description);
            $det.find('.discover').attr('href', activeData.btn_link.url).text(activeData.btn_text);

            gsap.set(detailsActive, { zIndex: 50, opacity: 0, x: -50 });
            gsap.to(detailsActive, { opacity: 1, x: 0, duration: 1.2, delay: 0.4, ease });
            gsap.set(detailsInactive, { zIndex: 45 });
            gsap.to(detailsInactive, { opacity: 0, x: -100, duration: 1.2, delay: 0.1, ease });

            const [active, ...rest] = order;
            updateCardSizes();
            const width = $container.width();
            const height = $container.height();
            const offsetTop = height - (cardHeight + 130);
            const offsetLeft = width - ( (cardWidth + gap) * 3 + 100 );

            // Animate current active to full screen
            gsap.to(getCard(active), {
                x: 0,
                y: 0,
                width: "100%",
                height: "100%",
                borderRadius: 0,
                duration: 1.2,
                ease,
                zIndex: 20,
                onComplete: () => {
                    if (settings.enable_zoom === 'yes') {
                        gsap.to(getCard(active), {
                            scale: 1.1,
                            duration: autoplaySpeed,
                            ease: "none",
                            overwrite: 'auto'
                        });
                    }
                }
            });

            // Reset scale for others and previous active
            order.slice(1).forEach(i => {
                gsap.set(getCard(i), { scale: 1 });
            });

            gsap.to(getCardContent(active), {
                opacity: 0,
                duration: 0.3,
                ease
            });

            gsap.to(getSliderItem(active), { x: 0, duration: 1.2, ease });
            
            const progressWidth = $container.find(".progress-sub-background").width();
            gsap.to($container.find(".progress-sub-foreground"), {
                width: (progressWidth / data.length) * (active + 1),
                duration: 1.2,
                ease
            });

            // Position others
            rest.forEach((i, index) => {
                const xPos = offsetLeft + index * (cardWidth + gap);
                gsap.to(getCard(i), {
                    x: xPos,
                    y: offsetTop,
                    width: cardWidth,
                    height: cardHeight,
                    duration: 1.2,
                    ease,
                    zIndex: 30,
                    borderRadius: settings.border_radius ? settings.border_radius.size : 10
                });

                gsap.to(getCardContent(i), {
                    x: xPos,
                    y: offsetTop + cardHeight - 80,
                    opacity: 1,
                    duration: 1.2,
                    ease,
                    zIndex: 40
                });

                gsap.to(getSliderItem(i), { x: (index + 1) * numberSize, duration: 1.2, ease });
            });

            setTimeout(() => {
                isAnimating = false;
                startAutoplay();
            }, 1200);
        }

        async function loop() {
            const indicator = $container.find(".indicator");
            gsap.set(indicator, { x: -$container.width() });
            await gsap.to(indicator, { x: 0, duration: autoplaySpeed, ease: "none" });
            step('next');
        }

        function startAutoplay() {
            loop();
        }

        function stopAutoplay() {
            gsap.killTweensOf($container.find(".indicator"));
            gsap.set($container.find(".indicator"), { x: -$container.width() });
        }

        // Event Listeners
        $container.find('.arrow-right').on('click', function() {
            step('next');
        });

        $container.find('.arrow-left').on('click', function() {
            step('prev');
        });

        // Initialize
        init();

        // Handle window resize
        jQuery(window).on('resize', function() {
            // Re-init or adjust positions if needed
        });
    });
});
