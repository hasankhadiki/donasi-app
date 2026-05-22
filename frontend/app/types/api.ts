export interface ApiResponse<T> {
  success: boolean;
  message: string;
  data: T;
  meta?: PaginationMeta;
  errors?: Record<string, string[]>;
}

export interface PaginationMeta {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

export interface User {
  id: number;
  name: string;
  email: string;
  phone_number: string;
  address: string | null;
  role: "admin" | "donatur";
}

export interface LoginResponse {
  user: User;
  access_token: string;
  refresh_token: string;
  token_type: string;
}

export interface RegisterResponse {
  user: User;
  token: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
}

export interface CampaignListItem {
  id: number;
  title: string;
  slug: string;
  thumbnail: string | null;
  short_description: string;
  target_amount: number;
  collected_amount: number;
  donor_count?: number;
  category?: Category | null;
  deadline?: string | null;
  end_date?: string | null;
  is_urgent?: boolean;
  status: "active" | "completed" | "closed";
  created_at: string;
}

export interface CampaignDetail extends CampaignListItem {
  description: string;
  user?: { id: number; name: string };
  kategori?: string;
  video_url?: string | null;
  unique_code?: string | null;
  progress_percentage?: number;
  days_left?: number;
}

export interface Donor {
  id: number;
  donor_name: string;
  amount: number;
  is_message_visible: boolean | true;
  message: string | null;
  is_anonymous: boolean;
  created_at: string;
}

export interface Donation {
  id: number;
  campaign: { id: number; title: string; slug: string };
  amount: number;
  unique_code: number;
  total_amount: number;
  fee_amount: number;
  donor_name: string;
  donor_phone: string;
  donor_email: string | null;
  message: string | null;
  is_anonymous: boolean;
  payment_method: "midtrans" | "manual_transfer";
  payment_status: "pending" | "paid" | "failed" | "expired" | "verifying";
  snap_token: string | null;
  transfer_proof: string | null;
  created_at: string;
}

export interface DonationCreatePayload {
  campaign_id: number;
  amount: number;
  donor_name: string;
  donor_phone: string;
  donor_email?: string;
  message?: string;
  is_anonymous: boolean;
  payment_method: "midtrans" | "manual_transfer";
  cover_fee: boolean;
}

export interface DonationCreateResponse {
  donation: Donation;
  snap_token?: string;
  payment_url?: string;
}

export interface DonationReport {
  id: number;
  campaign: { id: number; title: string; slug: string };
  title: string;
  description: string;
  file_url: string | null;
  created_at: string;
}

export interface Setting {
  site_name: string;
  site_description: string;
  site_tagline: string;
  contact_email: string;
  contact_phone: string;
  contact_whatsapp: string;
  contact_address: string;
  bank_name_1: string;
  bank_account_number_1: string;
  bank_account_name_1: string;
  bank_name_2: string;
  bank_account_number_2: string;
  bank_account_name_2: string;
  bank_name_3: string;
  bank_account_number_3: string;
  bank_account_name_3: string;
  social_facebook: string;
  social_twitter: string;
  social_instagram: string;
  social_youtube: string;
  social_tiktok: string;
  social_linkedin: string;
  midtrans_server_key: string;
  midtrans_client_key: string;
  midtrans_is_production: boolean | "false" | "true";
  midtrans_is_enabled: boolean | "false" | "true";
  donation_fee_type: "percent" | "fixed";
  donation_fee: string;
  mail_mailer: string;
  mail_host: string;
  mail_port: string;
  mail_username: string | null;
  mail_password: string | null;
  mail_encryption: string | null;
  site_logo: string;
  site_favicon: string;
  seo_title: string | null;
  seo_description: string | null;
  seo_keywords: string;
  seo_image: string;
  site_maintenance: boolean | "false" | "true";
  maintenance_message: string | null;
  google_analytics_id: string | null;
  custom_css: string | null;
  custom_js: string | null;
}

export interface PostListItem {
  id: number;
  title: string;
  slug: string;
  excerpt: string;
  thumbnail?: string | null;
  published_at: string;
  views: number;
  created_at: string;
  categories: string;
  author?: string | null;
}

export interface PostDetail extends PostListItem {
  content: string;
  categories: string;
}