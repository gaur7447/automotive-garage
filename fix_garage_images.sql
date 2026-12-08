USE automotive_garage;
UPDATE garages
SET image_url = REPLACE(
    image_url,
    'photo-1632823471565-1ecdf5c5f3b9',
    'photo-1486262715619-67b85e0b08d3'
)
WHERE image_url LIKE '%photo-1632823471565-1ecdf5c5f3b9%';
