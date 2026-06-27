window.MicEffects = (function () {
    const THEMES = {
        none:    { label: 'None',         wet: 0 },
        church:  { label: 'Church',       wet: 0.7,  reverbDecay: 2.5 },
        concert: { label: 'Concert Hall', wet: 0.5,  reverbDecay: 1.2 },
        echo:    { label: 'Echo',         wet: 0.6,  delayTime: 0.3,  feedback: 0.4 },
        karaoke: { label: 'Karaoke',      wet: 0.55, reverbDecay: 0.7, delayTime: 0.12, feedback: 0.2 },
        radio:   { label: 'Radio',        wet: 1,    filterType: 'bandpass', freq: 1500, Q: 0.8 },
    };

    let ctx = null;
    let source = null;
    let wetGain = null;
    let dryGain = null;
    let stream = null;
    let convolver = null;
    let delayNode = null;
    let feedbackGain = null;
    let filterNode = null;
    let currentTheme = 'none';
    let active = false;

    function createNoiseBuffer(duration) {
        const sr = ctx.sampleRate;
        const length = sr * duration;
        const buffer = ctx.createBuffer(2, length, sr);
        for (let ch = 0; ch < 2; ch++) {
            const data = buffer.getChannelData(ch);
            for (let i = 0; i < length; i++) {
                data[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / length, 3);
            }
        }
        return buffer;
    }

    function buildChain(themeName) {
        if (!ctx || !source) return;
        const theme = THEMES[themeName] || THEMES.none;

        if (convolver) { convolver.disconnect(); convolver = null; }
        if (delayNode) { delayNode.disconnect(); delayNode = null; }
        if (feedbackGain) { feedbackGain.disconnect(); feedbackGain = null; }
        if (filterNode) { filterNode.disconnect(); filterNode = null; }

        if (themeName === 'none') {
            source.disconnect();
            source.connect(dryGain);
            wetGain.gain.value = 0;
            dryGain.gain.value = 1;
            return;
        }

        wetGain.gain.value = theme.wet;
        dryGain.gain.value = 1 - theme.wet;

        source.disconnect();
        let lastNode = source;

        if (theme.filterType) {
            filterNode = ctx.createBiquadFilter();
            filterNode.type = theme.filterType;
            filterNode.frequency.value = theme.freq || 1500;
            filterNode.Q.value = theme.Q || 0.8;
            lastNode.connect(filterNode);
            lastNode = filterNode;
        }

        if (theme.reverbDecay) {
            convolver = ctx.createConvolver();
            convolver.buffer = createNoiseBuffer(theme.reverbDecay);
            lastNode.connect(convolver);
            convolver.connect(wetGain);
        }

        if (theme.delayTime) {
            delayNode = ctx.createDelay(1);
            delayNode.delayTime.value = theme.delayTime;
            feedbackGain = ctx.createGain();
            feedbackGain.gain.value = theme.feedback || 0.3;

            const delaySource = convolver || lastNode;
            delaySource.connect(delayNode);
            delayNode.connect(feedbackGain);
            feedbackGain.connect(delayNode);
            delayNode.connect(wetGain);
        }

        if (!theme.delayTime && convolver) {
            // already connected through convolver
        }

        wetGain.connect(ctx.destination);

        source.connect(dryGain);
        dryGain.connect(ctx.destination);
    }

    return {
        getThemes() { return THEMES; },
        getCurrentTheme() { return currentTheme; },
        isActive() { return active; },

        async init() {
            if (ctx) return true;
            try {
                stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                ctx = new (window.AudioContext || window.webkitAudioContext)();
                source = ctx.createMediaStreamSource(stream);
                wetGain = ctx.createGain();
                wetGain.gain.value = 0;
                dryGain = ctx.createGain();
                dryGain.gain.value = 1;
                source.connect(dryGain);
                dryGain.connect(ctx.destination);
                active = true;
                buildChain('none');
                return true;
            } catch {
                return false;
            }
        },

        setTheme(name) {
            if (!ctx) return;
            currentTheme = THEMES[name] ? name : 'none';
            buildChain(currentTheme);
        },

        async toggle() {
            if (!ctx) return this.init();
            if (active) {
                if (stream) stream.getTracks().forEach(t => t.stop());
                if (ctx) ctx.close();
                ctx = null; source = null; stream = null;
                wetGain = null; dryGain = null;
                convolver = null; delayNode = null;
                feedbackGain = null; filterNode = null;
                active = false;
            } else {
                return this.init();
            }
        },

        destroy() {
            if (stream) stream.getTracks().forEach(t => t.stop());
            if (ctx) ctx.close();
            ctx = null; source = null; stream = null;
            active = false;
        }
    };
})();
