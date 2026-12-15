<p align="center">
  <strong>Please review the <a href="LICENSE">LICENSE</a> before using this project.</strong><br/>
  <strong>Non-commercial use only — you may not use BirdNET-Pi to develop or sell a commercial product.</strong>
</p>

<h1 align="center">BirdNET-Pi</h1>

<p align="center">
  A real-time acoustic bird identification station for Raspberry Pi 5, 4B, 400, 3B+, and Zero 2 W — now with <strong>BirdNET+ V3.0</strong>, optional <strong>Western Palearctic vocalization tagging</strong>, weather correlation, and a modern responsive <strong>Flutter Web</strong> interface.
</p>

<p align="center">
  <img src="https://user-images.githubusercontent.com/60325264/140656397-bf76bad4-f110-467c-897d-992ff0f96476.png" alt="BirdNET-Pi Logo" width="140" />
</p>

<p align="center">
  <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/"><img src="https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-lightgrey.svg" alt="License CC BY-NC-SA 4.0" /></a>
</p>

<p align="center">
  <sub>Icon made by <a href="https://www.freepik.com" title="Freepik">Freepik</a> from <a href="https://www.flaticon.com/" title="Flaticon">www.flaticon.com</a></sub>
</p>

---

## About This Fork

This repository builds on the pioneering work of [**@mcguirepr89**](https://github.com/mcguirepr89/BirdNET-Pi) and the ongoing maintenance by [**Nachtzuster**](https://github.com/Nachtzuster/BirdNET-Pi).

The main goal of this fork is to pair BirdNET-Pi's rock-solid acoustic monitoring pipeline with a fast, responsive **Flutter Web frontend** (source code at [**simogogo/BirdNET-Pi_FlutterFrontend**](https://github.com/simogogo/BirdNET-Pi_FlutterFrontend)) and the latest **BirdNET+ V3.0** acoustic models — making daily review, phenology tracking, and citizen-science exports genuinely pleasant from both a desktop browser and a phone out in the field. Legacy utilities such as phpSysInfo, Adminer, Tiny File Manager, and the Web Terminal remain directly accessible from the app's System Tools menu.

### Highlights Added in This Fork

- **BirdNET+ V3.0 Models & Geomodel V3.0.4**: Support for both `BirdNET+_V3.0_Global_12K_FP16` and the lighter `pruned` variant, paired with the `V3.0.4` 14K geographic occurrence model, configurable audio chunk duration (`3s` or `5s`), CPU thread control for Raspberry Pi thermals, and optional non-avian sound classes (Mammalia, Amphibia, Insecta, anthropogenic sounds, and music).
- **Western Palearctic Vocalization Tagging (Optional ONNX Cap)**: When running BirdNET+ V3.0, you can enable a lightweight species-conditioned ONNX head that inspects the model's embeddings and labels detections as **Song**, **Flight Call**, or **Call** — purely as non-destructive metadata tags that never inflate or distort species totals.
- **Responsive Flutter Web UI (Desktop & Mobile)**: Built from scratch for fast navigation across large databases, with progressive loading, 20 UI languages, customizable color themes, and smooth touch scrolling on iOS and Android.
- **Species Trends & Weather Analytics**: Interactive 24-hour polar Rose Chart, Day vs. Night weather profile powered by [Open-Meteo](https://open-meteo.com/), daily detection timelines with temperature/wind overlays and stacked vocalization breakdowns, and a daily-by-hour density heatmap with astronomical sunrise and sunset curves.
- **Completely Revamped Charts & LDFCS**: Daily, weekly, and monthly interactive reports with hourly weather strips, newly detected species badges, full-species activity heatmaps, and Long Duration False Color Spectrograms (LDFCS).
- **eBird & Data Export Tools**: Dedicated eBird daily CSV + recordings export wizard, full CSV exports, and asynchronous ZIP archive generation for daily recordings.

### Upstream Improvements Included (from Nachtzuster & Community)

- Debian Bookworm and Raspberry Pi OS Trixie support
- Consolidated analysis, extraction, and server pipeline for greater stability on busy installations
- Updated `tflite_runtime` (2.17.1) for faster inference
- Daemonized `daily_plot.py` (`chart_viewer`) to eliminate slow cold-start overhead
- Support for the Species Range Model V2.4 – V2
- Daily charts covering all detected species (not limited to top/bottom 10) and swipe gestures (by `@croisez`)
- Backup & Restore scripts, updated Apprise library (90+ notification targets), and optional `tmpfs` storage for transient audio files

> **Note:** Already running Nachtzuster's fork? Jump straight to the [Migrating](#migrating) section below.

---

## How It Works

BirdNET-Pi is built on the [BirdNET framework](https://github.com/kahst/BirdNET-Analyzer) by [**@kahst**](https://github.com/kahst) (<a href="https://creativecommons.org/licenses/by-nc-sa/4.0/">CC BY-NC-SA 4.0</a>) and uses [pre-built TFLite binaries](https://github.com/PINTO0309/TensorflowLite-bin) by [**@PINTO0309**](https://github.com/PINTO0309). Connected to a USB microphone or sound card, your Raspberry Pi listens continuously, analyzes audio segments locally in real time, extracts matching clips with spectrograms, logs everything to SQLite, and can optionally share live detections with the global [BirdWeather](https://app.birdweather.com) network.

---

## Interface Tour (Desktop & Mobile)

> *All screenshots below were captured from a live BirdNET-Pi station with personal station details omitted.*

### Dashboard & Navigation

The home screen brings the entire station's live pulse onto one scrollable view: all-time and daily summary counters, recent detections with spectrograms and confidence badges, the **24-hour species distribution heatmap** aligned with hourly Open-Meteo weather icons, the **Long Duration False Color Spectrogram (LDFCS)**, and the live **Current Analysis (15s)** spectrogram at the bottom.

![Full Desktop Dashboard](docs/screenshots/home_desktop.png)

The slide-out drawer keeps every tool, species list, and live feed one tap away:

![Navigation Drawer](docs/screenshots/drawer.png)

### Recordings Archive (By Date, By Species, By Period)

Browse your station's archive chronologically by day (grouped either by species or by hour), across all time by species, or across custom date/time windows — including overnight ranges for nocturnal flight calls.

- Each species row shows its total detections along with a breakdown of classified vocalizations (**All | Song | Flight Call | Call**) whenever the WP vocalization cap is active.
- Expanding a species loads recordings progressively in chunks of 30, displaying individual vocalization badges right on each row.
- The **By Period** view adds instant vocalization filter chips alongside species, date, and time-of-day selectors.

| Recordings — By Date (Expanded Species) | Recordings — By Period (With Vocalization Filters) |
| :---: | :---: |
| ![Recordings By Date](docs/screenshots/recordings_date.png) | ![Recordings By Period](docs/screenshots/recordings_period.png) |

### Species Trends & Weather Correlation

Pick any species and date range to study its behavior over time:

- **Species Overview & Vocalization Breakdown**: All-time and period totals, first/last seen dates, external reference links, and an interactive **Vocalizations in period** bar with filter chips (**All / Song / Flight Call / Call**) that filter every chart on the page at once.
- **24-Hour Rose Chart & Day/Night Weather Radar**: See at a glance when a species peaks during the day and how clear, cloudy, foggy, rainy, or stormy conditions affect daytime vs. nocturnal activity.
- **Daily Timeline & Density Heatmap**: Overlay daily temperature and wind speed, switch the bar chart between **Total** and **By vocalization** stacked bars, and inspect seasonal shifts against astronomical **sunrise and sunset** curves.

![Trends Overview and Vocalization Breakdown](docs/screenshots/trends_overview.png)

| 24h Rose Chart & Weather Radar | Stacked Daily Timeline & Sunrise/Sunset Heatmap |
| :---: | :---: |
| ![Trends Rose and Radar](docs/screenshots/trends_charts.png) | ![Trends Timeline and Heatmap](docs/screenshots/trends_timeline_heatmap.png) |

### Daily, Weekly & Monthly Charts

Interactive reports combine detection totals, percentage deltas, newly spotted species pills, hourly Open-Meteo weather icons (temperature, wind direction, and wind speed), and an hourly species activity grid.

![Daily Charts and Weather Strip](docs/screenshots/charts_daily.png)

### Mobile Experience

The entire web UI adapts naturally to phone screens — handy for checking detections from the garden or verifying a rare call on the spot. Tapping any detection opens a full detail sheet with a high-resolution spectrogram, audio playback, vocalization confidence, and quick actions (**Delete**, **Change ID**, **Protect/Lock**, and **Download**).

<p align="center">
  <img src="docs/screenshots/home_mobile.png" width="23%" alt="Mobile Dashboard" />
  <img src="docs/screenshots/recordings_mobile.png" width="23%" alt="Mobile Recordings" />
  <img src="docs/screenshots/detail_sheet_mobile.png" width="23%" alt="Mobile Detection Detail Sheet" />
  <img src="docs/screenshots/trends_mobile.png" width="23%" alt="Mobile Trends" />
</p>

---

## Full Feature List

- **24/7 Local Audio Analysis**: Continuous recording and real-time classification with BirdNET+ V3.0 (FP16 / Pruned) or legacy BirdNET V2.4 / 6K models.
- **Automatic Clip Extraction & Disk Management**: Saves audio clips and spectrograms for confirmed detections, with configurable retention and automatic disk-space purging.
- **Species Lists & Filtering**: Inclusion lists, exclusion lists, and whitelists manageable directly from the web UI, alongside geographic range filtering (Geomodel V3.0.4 / V2.4).
- **Vocalization Tagging (Western Palearctic)**: Optional ONNX classifier tagging detections as `Song`, `Flight Call`, or `Call` without altering species statistics.
- **Live Monitoring**: Real-time audio streaming and live browser spectrogram, plus a streaming Analysis Log viewer.
- **Weather & Ecological Analytics**: Automated [Open-Meteo](https://open-meteo.com/) weather logging correlated with detections across charts and species trends.
- **Exports & Citizen Science**: One-click [eBird](https://ebird.org) daily checklist + recordings wizard, CSV export, async daily ZIP archive generator, and [BirdWeather](https://app.birdweather.com) upload support.
- **Notifications**: Built-in [Apprise](https://github.com/caronc/apprise) integration supporting 90+ notification platforms (Telegram, Pushover, Discord, Email, Home Assistant, and more).
- **Internationalization**: 20 UI languages in the Flutter frontend, plus localized bird common names across 35+ languages via the BirdNET+ V3.0 label table and community `l18n` dictionaries (credits to [@patlevin](https://github.com/patlevin) and Wikipedia).
- **Included Admin Stack**: [Caddy](https://caddyserver.com) web server, SQLite3 database, [Adminer](https://www.adminer.org/) DB manager, [Tiny File Manager](https://tinyfilemanager.github.io/), [phpSysInfo](https://github.com/phpsysinfo/phpsysinfo), [GoTTY](https://github.com/yudai/gotty) / [GoTTY x86](https://github.com/sorenisanerd/gotty) Web Terminal, and FTP server.

---

## Requirements

- **Hardware**: Raspberry Pi 5, Raspberry Pi 4B, Raspberry Pi 400, Raspberry Pi 3B+, or Raspberry Pi Zero 2 W *(3B+ and Zero 2 W must use 64-bit Lite)*
- **Operating System**: A microSD card running **64-bit Raspberry Pi OS** (Trixie or Bookworm; Lite is recommended, though Desktop works too). Download via [Raspberry Pi Imager](https://www.raspberrypi.com/software/).
- **Audio Input**: A USB microphone or USB sound card with an external microphone.

---

## Installation

> **Important:** Installing BirdNET-Pi alongside other web servers or services on the same OS image is not supported. Start from a clean Raspberry Pi OS 64-bit image.

Helpful reference guides from the original project:
- [General Installation Guide](https://github.com/mcguirepr89/BirdNET-Pi/wiki/Installation-Guide) *(note: pick 64-bit Bookworm/Trixie and use the `curl` command below pointing to this fork)*
- [Raspberry Pi 3B+ and Zero 2 W Installation Guide](https://github.com/mcguirepr89/BirdNET-Pi/wiki/RPi0W2-Installation-Guide)

Run the installer on your Raspberry Pi:

```bash
curl -s https://raw.githubusercontent.com/simogogo/BirdNET-Pi/main/newinstaller.sh | bash
```

The script handles system updates and dependencies automatically, so you can run it right after first boot. An installation log is written to `$HOME/installation-$(date "+%F").txt`.

---

## Accessing the Web Interface

Once installed, open any browser on the same local network and go to:

- `http://birdnetpi.local` (or your Raspberry Pi's IP address)
- **Default username**: `birdnet`
- **Default password**: empty — set a password in **Settings → Advanced Settings** as soon as you're up and running.

To switch the language of detected bird names, go to **Settings → Basic Settings** and choose your preferred **Database Language**.

---

## Updating

From the web interface, open **System Tools → Update**. If anything goes wrong during an update, save the output log and open an issue so we can take a look.

---

## Backup and Restore

Full backup and restore is handled via the command-line script:

```bash
# Create a backup archive
./scripts/backup_data.sh -a backup -f /mnt/birds/backup-$(date "+%F").tar

# Restore from an archive
./scripts/backup_data.sh -a restore -f /mnt/birds/backup-2024-07-09.tar
```

---

## Migrating from Another BirdNET-Pi Fork

Before switching repositories, make sure your current installation is up to date and **take a full backup** (a backup is also the only clean way to roll back).

> **OS note:** Upgrading an existing Bullseye installation in-place to Bookworm/Trixie is not recommended. If you are moving to a newer Raspberry Pi OS release, start from a fresh image and restore your backup.

To switch an existing installation to this fork:

```bash
cd ~/BirdNET-Pi
git remote remove origin
git remote add origin https://github.com/simogogo/BirdNET-Pi.git
./scripts/update_birdnet.sh
```

---

## x86_64 Support

Running BirdNET-Pi on `x86_64` Linux is supported primarily for developers and experienced Linux users:

- Use **Debian 12 or 13**
- Ensure your user has **passwordless `sudo`**

If you run inside **Proxmox**, users have reported needing the following CPU model configuration in `cpu-models.conf` for the custom TFLite build:

```text
cpu-model: BirdNet
    flags +sse4.1
    reported-model host
```

---

## Docker & Home Assistant

BirdNET-Pi can also be deployed via community container packages maintained by `@alexbelgium`:

- **Home Assistant Add-on**: [alexbelgium/hassio-addons — birdnet-pi](https://github.com/alexbelgium/hassio-addons/blob/master/birdnet-pi/README.md)
- **Standalone Docker Container**: [README_standalone.md](https://github.com/alexbelgium/hassio-addons/blob/master/birdnet-pi/README_standalone.md)

---

## Uninstallation

```bash
/usr/local/bin/uninstall.sh && cd ~ && rm -drf BirdNET-Pi
```

---

## Troubleshooting, Wiki & Community

- **Quick tip:** Many transient hiccups resolve themselves after restarting core services from **System Tools → Services → Restart Services**.
- **Issues vs. Discussions:** Please search existing issues before opening a new one, use **Issues** for bugs, and **Discussions** for ideas or setup questions. Please do not open bug reports about individual acoustic false positives — detection accuracy is determined by the underlying BirdNET models.
- **Helpful Wiki & Community Resources**:
  - [How BirdNET-Pi's Deep Neural Networks Work](https://github.com/mcguirepr89/BirdNET-Pi/wiki/BirdNET-Pi:-some-theory-on-classification-&-some-practical-hints)
  - [Sharing Your BirdNET-Pi Publicly](https://github.com/mcguirepr89/BirdNET-Pi/wiki/Sharing-Your-BirdNET-Pi)
  - [Backing Up and Restoring the Database](https://github.com/mcguirepr89/BirdNET-Pi/wiki/Backup-and-Restore-the-Database)
  - [Adjusting Your Sound Card](https://github.com/mcguirepr89/BirdNET-Pi/wiki/Adjusting-your-sound-card)
  - [Suggested USB Microphones](https://github.com/mcguirepr89/BirdNET-Pi/discussions/39) & [DIY Low-Noise Microphone Guide](https://github.com/DD4WH/SASS/wiki/Stereo--(Mono)-recording-low-noise-low-cost-system)
  - [Privacy Options](https://github.com/mcguirepr89/BirdNET-Pi/discussions/166)
  - [Share Your Setup & Results](https://github.com/mcguirepr89/BirdNET-Pi/discussions/69) and join [BirdWeather](https://app.birdweather.com)!

### Further Reading & Community Showcases

- [Marie Lelouche's *Out of Spaces*](https://www.lestanneries.fr/exposition/marie-lelouche-out-of-spaces/) — BirdNET-Pi in post-sculpture VR ([Press Kit](https://github.com/mcguirepr89/BirdNET-Pi-assets/blob/main/dp_out_of_spaces_marie_lelouche_digital_05_01_22.pdf))
- [Research on Noded BirdNET-Pi Networks for Farming](https://github.com/mcguirepr89/BirdNET-Pi-assets/blob/main/G23_Report_ModelBasedSysEngineering_FarmMarkBirdDetector_V1__Copy_.pdf)
- [PixCams Build Guide](https://pixcams.com/building-a-birdnet-pi-real-time-acoustic-bird-id-station/)
- [Core Electronics Build Article](https://core-electronics.com.au/projects/bird-calls-raspberry-pi)
- [RaspberryPi.com Blog Post](https://www.raspberrypi.com/news/classify-birds-acoustically-with-birdnet-pi/)
- [The MagPi Issue 119 Showcase Article](https://magpi.raspberrypi.com/issues/119/pdf)

---

## License & Credits

BirdNET-Pi is distributed under the terms in [LICENSE](LICENSE) (see also the original [mcguirepr89/BirdNET-Pi LICENSE](https://github.com/mcguirepr89/BirdNET-Pi/blob/main/LICENSE)) and relies on [BirdNET-Analyzer](https://github.com/kahst/BirdNET-Analyzer), licensed under **Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International (CC BY-NC-SA 4.0)**. **Commercial use is strictly prohibited.**

Got a spare Raspberry Pi sitting on a shelf? Consider donating spare compute to [Folding@home](https://foldingathome.org/).
