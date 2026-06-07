<?php
class Paginator {
    private int $totalRecords;
    private int $recordsPerPage;
    private int $currentPage;
    private int $totalPages;

    public function __construct(int $totalRecords, int $recordsPerPage = 10, int $currentPage = 1) {
        $this->totalRecords = max(0, $totalRecords);
        $this->recordsPerPage = max(1, $recordsPerPage);
        $this->currentPage = max(1, $currentPage);
        $this->totalPages = max(1, (int)ceil($this->totalRecords / $this->recordsPerPage));
    }

    public function getOffset(): int {
        return ($this->currentPage - 1) * $this->recordsPerPage;
    }

    public function getLimit(): int {
        return $this->recordsPerPage;
    }

    public function getCurrentPage(): int {
        return $this->currentPage;
    }

    public function getTotalPages(): int {
        return $this->totalPages;
    }

    public function hasPrev(): bool {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool {
        return $this->currentPage < $this->totalPages;
    }

    public function getLinks(string $baseUrl, array $queryParams = []): string {
        $html = '<nav><ul class="pagination">';
        for ($i = 1; $i <= $this->totalPages; $i++) {
            $queryParams['page'] = $i;
            $query = http_build_query($queryParams);
            $active = ($i === $this->currentPage) ? ' active' : '';
            $html .= sprintf(
                '<li class="page-item%s"><a class="page-link" href="%s?%s">%d</a></li>',
                $active,
                htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($query, ENT_QUOTES, 'UTF-8'),
                $i
            );
        }
        $html .= '</ul></nav>';
        return $html;
    }
}