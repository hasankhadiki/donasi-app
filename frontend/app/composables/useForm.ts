import type { ZodSchema, ZodError } from "zod";

type FormErrors<T> = Partial<Record<keyof T, string>>;

interface UseFormOptions<T extends Record<string, any>> {
  schema: ZodSchema<T>;
  initialValues: T;
}

export function useForm<T extends Record<string, any>>(
  options: UseFormOptions<T>
) {
  const values = reactive<T>({ ...options.initialValues }) as T;
  const errors = reactive<FormErrors<T>>({}) as FormErrors<T>;
  const isSubmitting = ref(false);
  const isDirty = ref(false);

  watch(
    () => ({ ...values }),
    () => {
      isDirty.value = true;
    },
    { deep: true }
  );

  function clearErrors() {
    for (const key of Object.keys(errors) as Array<keyof T>) {
      delete errors[key];
    }
  }

  function validate(): boolean {
    clearErrors();
    try {
      options.schema.parse(values);
      return true;
    } catch (e) {
      const zodError = e as ZodError;
      for (const issue of zodError.issues) {
        const field = issue.path[0] as keyof T;
        if (!errors[field]) {
          (errors as any)[field] = issue.message;
        }
      }
      return false;
    }
  }

  function validateField(field: keyof T) {
    delete errors[field];
    try {
      options.schema.parse(values);
    } catch (e) {
      const zodError = e as ZodError;
      const issue = zodError.issues.find((i) => i.path[0] === field);
      if (issue) {
        (errors as any)[field] = issue.message;
      }
    }
  }

  function setFieldError(field: keyof T, message: string) {
    (errors as any)[field] = message;
  }

  function setServerErrors(serverErrors: Record<string, string[]>) {
    for (const [field, messages] of Object.entries(serverErrors)) {
      if (messages.length > 0) {
        (errors as any)[field] = messages[0];
      }
    }
  }

  async function handleSubmit(fn: (data: T) => Promise<any>) {
    if (!validate()) return;

    isSubmitting.value = true;
    try {
      await fn({ ...values });
    } catch (err: any) {
      if (err?.response?.status === 422) {
        const body = err.response._data;
        if (body?.errors) {
          setServerErrors(body.errors);
        } else if (body?.message) {
          setFieldError(
            Object.keys(values)[0] as keyof T,
            body.message
          );
        }
      }
      throw err;
    } finally {
      isSubmitting.value = false;
    }
  }

  function reset() {
    Object.assign(values, { ...options.initialValues });
    clearErrors();
    isDirty.value = false;
    isSubmitting.value = false;
  }

  return {
    values,
    errors,
    isSubmitting: readonly(isSubmitting),
    isDirty: readonly(isDirty),
    validate,
    validateField,
    handleSubmit,
    setFieldError,
    setServerErrors,
    reset,
    clearErrors,
  };
}
