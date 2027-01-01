@include('errors.layout', ['code' => $exception->getStatusCode(), 'ja' => '困った', 'title' => 'Không mở được trang này', 'message' => 'Yêu cầu không hợp lệ. Hãy quay về trang chủ và thử lại.'])
