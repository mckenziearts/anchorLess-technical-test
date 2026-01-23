export interface Media {
  id: string;
  name: string;
  file_name: string;
  mime_type: string;
  size: number;
  human_readable_size: string;
  url: string;
  thumb_url: string;
  collection_name: string;
  created_at: string;
}

export interface DocumentsResponse {
  success: boolean;
  message: string;
  data: {
    documents: {
      identity: Media[];
      photos: Media[];
      supporting: Media[];
    };
    total: number;
  };
}

export interface UploadResponse {
  success: boolean;
  message: string;
  data: Media;
}

export interface LoginResponse {
  success: boolean;
  message: string;
  data: {
    user: { id: number; name: string; email: string };
    token: string;
  };
}

export type Category = "identity" | "photos" | "supporting";
