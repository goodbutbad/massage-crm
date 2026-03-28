
document.addEventListener('DOMContentLoaded', function() {
    // Координаты для Москвы, ул. Примерная, д. 10
    const salonCoords = [55.7558, 37.6173];
    const zoomLevel = 15;
    
    // Инициализация карты
    const map = L.map('map', {
        zoomControl: false,
        scrollWheelZoom: false
    }).setView(salonCoords, zoomLevel);
    
    // Добавление тайлов OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);
    
    // Добавление контролов зума с кастомным позиционированием
    L.control.zoom({
        position: 'bottomright'
    }).addTo(map);
    
    // Создание кастомной иконки для маркера
    const greenIcon = L.divIcon({
        className: 'custom-marker',
        html: `
            <div style="
                background: var(--primary-green);
                width: 40px;
                height: 40px;
                border-radius: 50%;
                border: 3px solid white;
                box-shadow: 0 2px 10px rgba(0,0,0,0.3);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 1.5rem;
            ">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
        `,
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
    });
    
    // Добавление маркера
    const marker = L.marker(salonCoords, { icon: greenIcon }).addTo(map);
    
    // Содержимое попапа
    const popupContent = `
        <div class="map-marker-popup">
            <h3>Массажный салон</h3>
            <p><strong>Адрес:</strong> г. Москва, ул. Примерная, д. 10</p>
            <p><strong>Метро:</strong> Центральная (5 минут пешком)</p>
            <p><strong>Часы работы:</strong> Ежедневно 10:00–22:00</p>
            <a href="https://yandex.ru/maps/?pt=${salonCoords[1]},${salonCoords[0]}&z=${zoomLevel}&l=map" 
               target="_blank" 
               class="btn-directions">
                <i class="bi bi-signpost-split"></i> Построить маршрут
            </a>
        </div>
    `;
    
    marker.bindPopup(popupContent);
    
    // Кнопки управления картой
    const zoomInBtn = document.getElementById('zoomInBtn');
    const zoomOutBtn = document.getElementById('zoomOutBtn');
    const locateBtn = document.getElementById('locateBtn');
    const resetViewBtn = document.getElementById('resetViewBtn');
    
    zoomInBtn?.addEventListener('click', () => {
        map.zoomIn();
    });
    
    zoomOutBtn?.addEventListener('click', () => {
        map.zoomOut();
    });
    
    locateBtn?.addEventListener('click', () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userCoords = [position.coords.latitude, position.coords.longitude];
                    map.flyTo(userCoords, 13);
                    
                    // Добавляем маркер местоположения пользователя
                    const userIcon = L.divIcon({
                        className: 'user-location-marker',
                        html: `
                            <div style="
                                background: #3B82F6;
                                width: 32px;
                                height: 32px;
                                border-radius: 50%;
                                border: 3px solid white;
                                box-shadow: 0 2px 10px rgba(0,0,0,0.3);
                            ">
                            </div>
                        `,
                        iconSize: [32, 32],
                        iconAnchor: [16, 32]
                    });
                    
                    L.marker(userCoords, { icon: userIcon })
                        .addTo(map)
                        .bindPopup('Ваше местоположение')
                        .openPopup();
                },
                (error) => {
                    console.error('Ошибка получения местоположения:', error);
                    alert('Не удалось определить ваше местоположение');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }
    });
    
    resetViewBtn?.addEventListener('click', () => {
        map.flyTo(salonCoords, zoomLevel);
    });
    
    // Автоматическое открытие попапа на мобильных устройствах
    if (window.innerWidth <= 768) {
        setTimeout(() => {
            marker.openPopup();
        }, 1000);
    }
    
    // Включаем скролл зум на компьютерах
    if (window.innerWidth > 768) {
        map.scrollWheelZoom.enable();
    }
    
    // Адаптация карты при изменении размера окна
    window.addEventListener('resize', () => {
        map.invalidateSize();
    });
});
