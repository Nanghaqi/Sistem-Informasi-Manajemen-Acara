@extends('admin.layouts.template')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="flex flex-wrap -mx-3">
          <!-- card1 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total Event</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $total_event }}</h5>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-violet-500">
                      <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card2 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total Peserta</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $total_peserta }}</h5>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
                      <i class="ni leading-none ni-world text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card3 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pendaftaran Baru</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $pendaftaran_baru }}</h5>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
                      <i class="ni leading-none ni-paper-diploma text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card4 -->
          <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pembayaran Pending</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $pembayaran_pending }}</h5>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
                      <i class="ni leading-none ni-cart text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap mt-6 -mx-3">
            <div class="w-full max-w-full px-3 mt-0 mb-6 lg:mb-0 lg:w-7/12 lg:flex-none">
                <div class="relative flex flex-col min-w-0 break-words bg-white border-0 border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl dark:bg-gray-950 border-black-125 rounded-2xl bg-clip-border">
                    <div class="p-4 pb-0 mb-0 rounded-t-4">
                    <div class="flex justify-between">
                        <h6 class="mb-2 dark:text-white">Event Mendatang</h6>
                    </div>
                    </div>
                    <div class="overflow-x-auto">
                    <table class="items-center w-full mb-4 align-top border-collapse border-gray-200 dark:border-white/40">
                        <tbody>
                        @forelse($event_mendatang as $event)
                        <tr>
                            <td class="p-2 align-middle bg-transparent border-b w-3/10 whitespace-nowrap dark:border-white/40">
                            <div class="flex items-center px-2 py-1">

                                <i class="bi bi-calendar-event me-2"></i>
                                <div class="ml-6">
                                <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-60">Judul:</p>
                                <h6 class="mb-0 text-sm leading-normal dark:text-white">{{ $event->judul }}</h6>
                                </div>
                            </div>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap dark:border-white/40">
                            <div class="text-center">
                                <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-60">Tanggal & Waktu:</p>
                                <h6 class="mb-0 text-sm leading-normal dark:text-white">{{ $event->tanggal_waktu->format('d/m/Y H:i') }}</h6>
                            </div>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap dark:border-white/40">
                            <div class="text-center">
                                <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-60">Lokasi:</p>
                                <h6 class="mb-0 text-sm leading-normal dark:text-white">{{ $event->lokasi }}</h6>
                            </div>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap dark:border-white/40">
                            <div class="text-center">
                                <p class="mb-0 text-xs font-semibold leading-tight dark:text-white dark:opacity-60">Kuota:</p>
                                <h6 class="mb-0 text-sm leading-normal dark:text-white">{{ $event->kuota_tersedia }} / {{ $event->kapasitas }}</h6>
                            </div>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap dark:border-white/40">
                            <div class="flex justify-center">
                                <a href="{{ route('admin.event.show', $event->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center dark:text-white">Tidak ada event mendatang</td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>


          <div class="w-full max-w-full px-3 mt-0 lg:w-5/12 lg:flex-none">
            <div class="border-black/12.5 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
                <div class="p-4 pb-0 rounded-t-4">
                <h6 class="mb-0 dark:text-white">Pendaftar Masuk</h6>
                </div>
                <div class="flex-auto p-4">
                <ul class="flex flex-col pl-0 mb-0 rounded-lg">
                    @forelse($pendaftaran_terbaru as $daftar)
                    <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-xl text-inherit">
                    <div class="flex items-center">
                        <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-zinc-800 to-zinc-700 dark:bg-gradient-to-tl dark:from-slate-750 dark:to-gray-850 rounded-xl">
                        <i class="text-white ni ni-single-02 relative top-0.75 text-xxs"></i>
                        </div>
                        <div class="flex flex-col">
                        <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">{{ $daftar->peserta->nama_singkat }}</h6>
                        <span class="text-xs leading-tight dark:text-white/80">{{ $daftar->event->judul }}</span>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $daftar->status == 'terkonfirmasi' ? 'bg-green-500 text-white' : 'bg-yellow-500 text-white' }}">
                        {{ ucfirst($daftar->status) }}
                        </span>
                        <small class="ml-2 text-xs text-slate-500 dark:text-white/60">{{ $daftar->created_at->diffForHumans() }}</small>
                    </div>
                    </li>
                    @empty
                    <li class="text-center py-2 text-slate-700 dark:text-white">
                    Tidak ada pendaftaran terbaru
                    </li>
                    @endforelse
                </ul>
                </div>
            </div>
        </div>
</div>
@endsection
