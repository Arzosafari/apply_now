import { useQuery } from '@tanstack/react-query';
import { publicApi } from './api';
import { useLocale } from './i18n';

export function useSiteData() {
  const { locale } = useLocale();
  return useQuery({
    queryKey: ['site', locale],
    queryFn: publicApi.site,
    staleTime: 0,
    retry: 2,
  });
}
