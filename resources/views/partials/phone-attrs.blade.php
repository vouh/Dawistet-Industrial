inputmode="tel" pattern="[0-9+\(\)\s.\-]{7,20}" title="Numbers only, e.g. 0712 345 678 or +254 712 345 678" oninput="this.value = this.value.replace(/[^0-9+()\s.\-]/g, '')"
