@include('errors.layout', ['code' => $exception->getStatusCode(), 'ja' => '故障', 'title' => 'Hệ thống gặp sự cố', 'message' => 'Vui lòng thử lại sau ít phút.'])
