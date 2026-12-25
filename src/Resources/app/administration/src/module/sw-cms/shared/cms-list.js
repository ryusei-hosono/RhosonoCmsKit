export function moveListItem(items, index, delta) {
    const targetIndex = index + delta;
    if (
        !Array.isArray(items) ||
        targetIndex < 0 ||
        targetIndex >= items.length
    ) {
        return Array.isArray(items) ? [...items] : [];
    }

    const next = [...items];
    const [moved] = next.splice(index, 1);
    next.splice(targetIndex, 0, moved);

    return next;
}

export function removeListItem(items, index) {
    if (!Array.isArray(items)) {
        return [];
    }

    return items.filter((_, itemIndex) => itemIndex !== index);
}
