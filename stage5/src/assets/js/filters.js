document.addEventListener("DOMContentLoaded", () => {
    const filterForm = document.getElementById("filter-form");
    if (!filterForm) return;

    const tbody = document.getElementById("albums-tbody");
    const table = document.getElementById("albums-table");
    const emptyState = document.getElementById("empty-state");
    const clearBtn = document.getElementById("clear-filters");
    const textInputs = filterForm.querySelectorAll(
        'input[type="text"], input[type="number"]',
    );
    const selectInput = filterForm.querySelector("select");

    let debounceTimer;
    let currentController = null;

    // Escapa caracteres HTML para evitar XSS ao renderizar via JS
    const escapeHtml = (str) => {
        const div = document.createElement("div");
        div.textContent = str ?? "";
        return div.innerHTML;
    };

    const hasActiveFilters = () => {
        const formData = new FormData(filterForm);
        for (const value of formData.values()) {
            if (value.trim() !== "") return true;
        }
        return false;
    };

    const fetchAlbums = async () => {
        // Cancela pedido anterior se ainda estiver em curso
        if (currentController) currentController.abort();
        currentController = new AbortController();

        const params = new URLSearchParams(new FormData(filterForm));
        const cleanParams = new URLSearchParams();

        for (const [key, val] of params.entries()) {
            if (val.trim() !== "") cleanParams.append(key, val.trim());
        }

        // Atualiza o URL na barra de endereços sem recarregar a página
        const newUrl = cleanParams.toString()
            ? `${window.location.pathname}?${cleanParams.toString()}`
            : window.location.pathname;
        window.history.replaceState({}, "", newUrl);

        // Mostra ou esconde o botão Clear
        clearBtn.style.display = hasActiveFilters() ? "" : "none";

        // Efeito visual sutil durante o carregamento
        tbody.style.opacity = "0.5";

        cleanParams.append("ajax", "1");

        try {
            const response = await fetch(
                `/albums.php?${cleanParams.toString()}`,
                {
                    signal: currentController.signal,
                },
            );
            const albums = await response.json();

            if (albums.length === 0) {
                table.style.display = "none";
                emptyState.style.display = "";
            } else {
                emptyState.style.display = "none";
                table.style.display = "";

                tbody.innerHTML = albums
                    .map(
                        (album) => `
                    <tr>
                        <td>${escapeHtml(album.title)}</td>
                        <td>${escapeHtml(album.artist_name)}</td>
                        <td>${escapeHtml(String(album.release_year))}</td>
                        <td><span class="badge">${escapeHtml(album.type)}</span></td>
                        <td>
                            <a href="/edit_album.php?mbid=${encodeURIComponent(album.mbid)}" class="btn btn-edit">Edit</a>
                            <form action="/actions/delete_album.php" method="POST" style="display: inline;" onsubmit="return confirm('Delete this album?');">
                                <input type="hidden" name="mbid" value="${escapeHtml(album.mbid)}">
                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                `,
                    )
                    .join("");
            }
        } catch (err) {
            if (err.name !== "AbortError") {
                console.error("Error fetching albums:", err);
            }
        } finally {
            tbody.style.transition = "opacity 0.18s ease";
            tbody.style.opacity = "1";
        }
    };

    // Evita submit tradicional caso o utilizador carregue em Enter
    filterForm.addEventListener("submit", (e) => {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchAlbums();
    });

    textInputs.forEach((input) => {
        input.addEventListener("input", () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchAlbums, 220);
        });
    });

    if (selectInput) {
        selectInput.addEventListener("change", fetchAlbums);
    }

    if (clearBtn) {
        clearBtn.addEventListener("click", () => {
            filterForm.reset();
            // Garante que os valores iniciais do PHP também são limpos
            textInputs.forEach((input) => (input.value = ""));
            if (selectInput) selectInput.value = "";
            fetchAlbums();
        });
    }
});
