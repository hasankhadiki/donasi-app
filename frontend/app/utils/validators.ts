const PHONE_REGEX = /^(\+62|62|0)8[1-9][0-9]{7,11}$/;
const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const MIN_DONATION = 1_000;
const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB
const ACCEPTED_IMAGE_TYPES = ["image/jpeg", "image/png", "image/jpg"];

export function isValidPhone(phone: string): boolean {
  return PHONE_REGEX.test(phone.replace(/[\s-]/g, ""));
}

export function isValidEmail(email: string): boolean {
  return EMAIL_REGEX.test(email);
}

export function isMinDonation(amount: number): boolean {
  return amount >= MIN_DONATION;
}

export function isValidFileSize(size: number): boolean {
  return size <= MAX_FILE_SIZE;
}

export function isValidImageType(type: string): boolean {
  return ACCEPTED_IMAGE_TYPES.includes(type);
}

export function isNotEmpty(value: string): boolean {
  return value.trim().length > 0;
}

export function isMinLength(value: string, min: number): boolean {
  return value.length >= min;
}
