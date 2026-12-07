document.addEventListener("DOMContentLoaded", function () {
    const endingAchievement = document.querySelector(".p3-ending-achievement");
    const badgeContainer = document.querySelector(".p3-ending-badge");
    const certificateStamp = document.getElementById("certificateStamp");

    const statElements = [
        document.getElementById("codePower"),
        document.getElementById("sanity"),
        document.getElementById("health"),
        document.getElementById("attendance")
    ];

    const finalValues = statElements.map(element => {
        if (!element) return NaN;
        return Number(element.textContent.trim());
    });

    const canAnimateStats =
        statElements.every(Boolean) &&
        finalValues.every(Number.isFinite);

    const animationConfig = {
        badgeDuration: 850,
        badgeDelay: 3000,
        countDuration: 2000,
        stampDelay: 2000,
        stampDuration: 500
    };

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    let animationTimer = null;
    let animationFrame = null;
    let stampAnimation = null;
    let badgeEndHandler = null;
    let animationRun = 0;

    function resetAnimations() {
        animationRun++;

        if (animationTimer !== null) {
            clearTimeout(animationTimer);
            animationTimer = null;
        }

        if (animationFrame !== null) {
            cancelAnimationFrame(animationFrame);
            animationFrame = null;
        }

        if (badgeContainer && badgeEndHandler) {
            badgeContainer.removeEventListener("animationend", badgeEndHandler);
            badgeEndHandler = null;
        }

        if (stampAnimation) {
            stampAnimation.cancel();
            stampAnimation = null;
        }

        if (endingAchievement) {
            endingAchievement.classList.remove("is-unlocking");
        }

        if (certificateStamp) {
            certificateStamp.classList.remove("is-stamping", "is-stamp-pending");
            certificateStamp.style.opacity = "1";
            certificateStamp.style.visibility = "visible";
        }
    }

    function animateStats(run, onComplete) {
        if (run !== animationRun) return;

        if (!canAnimateStats) {
            onComplete();
            return;
        }

        const startTime = performance.now();

        function updateNumbers(currentTime) {
            if (run !== animationRun) return;

            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / animationConfig.countDuration, 1);

            statElements.forEach((element, index) => {
                const target = finalValues[index];
                const currentValue = Math.round(target * progress);
                element.textContent = progress === 1 ? target : currentValue;
            });

            if (progress < 1) {
                animationFrame = requestAnimationFrame(updateNumbers);
            } else {
                animationFrame = null;
                statElements.forEach((element, index) => {
                    element.textContent = finalValues[index];
                });
                onComplete();
            }
        }

        animationFrame = requestAnimationFrame(updateNumbers);
    }

    function playStampAnimation(run) {
        if (run !== animationRun || !certificateStamp) return;

        certificateStamp.style.visibility = "visible";
        certificateStamp.style.opacity = "1";

        if (
            reducedMotion.matches ||
            typeof certificateStamp.animate !== "function"
        ) {
            return;
        }

        const computedTransform = getComputedStyle(certificateStamp).transform;
        const baseTransform = computedTransform === "none" ? "" : computedTransform;

        stampAnimation = certificateStamp.animate(
            [{
                opacity: 0,
                transform: `${baseTransform} scale(2.2)`,
                offset: 0
            },
            {
                opacity: 1,
                transform: `${baseTransform} scale(.9)`,
                offset: .55
            },
            {
                opacity: 1,
                transform: `${baseTransform} scale(1.08)`,
                offset: .78
            },
            {
                opacity: 1,
                transform: `${baseTransform} scale(1)`,
                offset: 1
            }
            ], {
            duration: animationConfig.stampDuration,
            easing: "ease-out",
            fill: "none"
        }
        );
    }

    function playSettlementAnimation() {
        resetAnimations();
        const currentRun = animationRun;

        if (reducedMotion.matches) {
            if (canAnimateStats) {
                statElements.forEach((element, index) => {
                    element.textContent = finalValues[index];
                });
            }
            if (certificateStamp) {
                certificateStamp.style.opacity = "1";
                certificateStamp.style.visibility = "visible";
            }
            return;
        }

        if (canAnimateStats) {
            statElements.forEach(element => {
                element.textContent = "0";
            });
        }

        if (certificateStamp) {
            certificateStamp.style.opacity = "0";
            certificateStamp.style.visibility = "hidden";
        }

        let badgeCompleted = false;

        function afterBadgeAnimation() {
            if (currentRun !== animationRun || badgeCompleted) {
                return;
            }
            badgeCompleted = true;

            clearTimeout(animationTimer);
            animationTimer = null;

            if (badgeContainer && badgeEndHandler) {
                badgeContainer.removeEventListener("animationend", badgeEndHandler);
                badgeEndHandler = null;
            }

            animationTimer = setTimeout(() => {
                if (currentRun !== animationRun) return;

                animateStats(currentRun, function () {
                    if (currentRun !== animationRun) return;

                    animationTimer = setTimeout(() => {
                        if (currentRun !== animationRun) return;

                        playStampAnimation(currentRun);
                        animationTimer = null;
                    }, animationConfig.stampDelay);
                });
            }, animationConfig.badgeDelay);
        }

        badgeEndHandler = function (event) {
            if (
                event.target === badgeContainer &&
                event.animationName === "p3BadgeUnlock"
            ) {
                afterBadgeAnimation();
            }
        };

        if (badgeContainer) {
            badgeContainer.addEventListener("animationend", badgeEndHandler);
        }

        if (endingAchievement) {
            void endingAchievement.offsetWidth;
            endingAchievement.classList.add("is-unlocking");
        }

        animationTimer = setTimeout(
            afterBadgeAnimation,
            animationConfig.badgeDuration + 100
        );
    }

    playSettlementAnimation();
});