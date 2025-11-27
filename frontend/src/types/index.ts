export interface User {
  id: number;
  name: string;
  email: string;
  subscription_tier: 'free' | 'premium' | 'pro';
  stripe_customer_id?: string;
  created_at: string;
  updated_at: string;
}

export interface Questionnaire {
  id: number;
  user_id: number;
  data: QuestionnaireData;
  ai_analysis?: string;
  created_at: string;
  updated_at: string;
}

export interface QuestionnaireData {
  current_country: string;
  annual_income: number;
  assets?: number;
  profession?: string;
  family_status?: string;
  target_countries?: string[];
  move_timeframe?: string;
  priorities?: string[];
  [key: string]: any;
}

export interface TaxCalculation {
  id: number;
  user_id: number;
  current_country: string;
  target_country: string;
  income: number;
  results: TaxCalculationResults;
  created_at: string;
  updated_at: string;
}

export interface TaxCalculationResults {
  current_country: CountryTaxInfo;
  target_country: CountryTaxInfo;
  comparison: TaxComparison;
}

export interface CountryTaxInfo {
  country: string;
  gross_income: number;
  total_tax: number;
  net_income: number;
  effective_rate: number;
  breakdown: Record<string, { rate: string; amount: number }>;
}

export interface TaxComparison {
  tax_savings: number;
  savings_percentage: number;
  net_income_increase: number;
}

export interface Roadmap {
  id: number;
  user_id: number;
  questionnaire_id?: number;
  content: string;
  created_at: string;
  updated_at: string;
}

export interface Subscription {
  id: number;
  user_id: number;
  stripe_subscription_id: string;
  plan: 'free' | 'premium' | 'pro';
  status: string;
  trial_ends_at?: string;
  ends_at?: string;
  created_at: string;
  updated_at: string;
}

export interface Plan {
  price: number;
  name: string;
  price_id?: string | null;
}

export interface ApiResponse<T = any> {
  success: boolean;
  message?: string;
  data?: T;
  error?: string;
}

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
}

export interface AuthResponse {
  user: User;
  token: string;
}
