document.addEventListener('DOMContentLoaded', function() {
    const channelsContainer = document.getElementById('channelsContainer');
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const playerModal = new bootstrap.Modal(document.getElementById('playerModal'));
    const videoPlayer = document.getElementById('videoPlayer');
    const channelTitle = document.getElementById('channelTitle');
    const channelInfo = document.getElementById('channelInfo');
    
    let allChannels = [];
    let currentCategory = 'all';
    
    // Sample channels data (In production, load from API)
    const sampleChannels = [
        {
            id: 1,
            name: 'News Channel',
            logo: 'https://via.placeholder.com/100x60/007bff/ffffff?text=News',
            category: 'news',
            url: 'https://example.com/stream1.m3u8',
            description: '24/7 News Coverage'
        },
        {
            id: 2,
            name: 'Sports Channel',
            logo: 'https://via.placeholder.com/100x60/28a745/ffffff?text=Sports',
            category: 'sports',
            url: 'https://example.com/stream2.m3u8',
            description: 'Live Sports Events'
        },
        {
            id: 3,
            name: 'Movie Channel',
            logo: 'https://via.placeholder.com/100x60/dc3545/ffffff?text=Movies',
            category: 'movies',
            url: 'https://example.com/stream3.m3u8',
            description: 'Latest Movies'
        },
        {
            id: 4,
            name: 'Entertainment',
            logo: 'https://via.placeholder.com/100x60/ffc107/000000?text=Entertain',
            category: 'entertainment',
            url: 'https://example.com/stream4.m3u8',
            description: 'TV Shows & Series'
        }
    ];
    
    // Initialize with sample data
    allChannels = sampleChannels;
    renderChannels(allChannels);
    
    // Load channels from API (Uncomment in production)
    /*
    fetch('api/channels.php')
        .then(response => response.json())
        .then(data => {
            allChannels = data;
            renderChannels(data);
        });
    */
    
    // Render channels
    function renderChannels(channels) {
        channelsContainer.innerHTML = '';
        
        channels.forEach(channel => {
            const col = document.createElement('div');
            col.className = 'col-md-3 col-sm-6 mb-4';
            
            col.innerHTML = `
                <div class="card channel-card h-100" data-id="${channel.id}" data-category="${channel.category}">
                    <div class="position-relative">
                        <img src="${channel.logo}" class="card-img-top" alt="${channel.name}" style="height: 150px; object-fit: cover;">
                        <span class="badge bg-danger live-badge">LIVE</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">${channel.name}</h5>
                        <p class="card-text text-muted small">${channel.description}</p>
                        <span class="badge bg-secondary">${channel.category}</span>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-sm btn-primary play-btn w-100" data-channel='${JSON.stringify(channel).replace(/'/g, "&#39;")}'>
                            <i class="fas fa-play"></i> Play Now
                        </button>
                    </div>
                </div>
            `;
            
            channelsContainer.appendChild(col);
        });
        
        // Add click event to play buttons
        document.querySelectorAll('.play-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const channelData = JSON.parse(this.dataset.channel.replace(/&#39;/g, "'"));
                playChannel(channelData);
            });
        });
    }
    
    // Play channel
    function playChannel(channel) {
        channelTitle.textContent = channel.name;
        channelInfo.innerHTML = `
            <h6>${channel.name}</h6>
            <p>${channel.description}</p>
            <small class="text-muted">Category: ${channel.category}</small>
        `;
        
        // Check if HLS is supported
        if (Hls.isSupported()) {
            const hls = new Hls();
            hls.loadSource(channel.url);
            hls.attachMedia(videoPlayer);
            hls.on(Hls.Events.MANIFEST_PARSED, function() {
                videoPlayer.play();
            });
        } else if (videoPlayer.canPlayType('application/vnd.apple.mpegurl')) {
            videoPlayer.src = channel.url;
            videoPlayer.addEventListener('loadedmetadata', function() {
                videoPlayer.play();
            });
        }
        
        playerModal.show();
    }
    
    // Search functionality
    searchBtn.addEventListener('click', filterChannels);
    searchInput.addEventListener('input', filterChannels);
    
    function filterChannels() {
        const searchTerm = searchInput.value.toLowerCase();
        
        let filtered = allChannels.filter(channel => {
            const matchesSearch = channel.name.toLowerCase().includes(searchTerm) || 
                                 channel.description.toLowerCase().includes(searchTerm);
            const matchesCategory = currentCategory === 'all' || channel.category === currentCategory;
            return matchesSearch && matchesCategory;
        });
        
        renderChannels(filtered);
    }
    
    // Category filter
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            categoryButtons.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            currentCategory = this.dataset.category;
            filterChannels();
        });
    });
    
    // Close modal event
    document.getElementById('playerModal').addEventListener('hidden.bs.modal', function() {
        videoPlayer.pause();
        if (videoPlayer.hls) {
            videoPlayer.hls.destroy();
        }
    });
});