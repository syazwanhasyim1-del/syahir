//+------------------------------------------------------------------+
//|                                             XAUUSD_Signal.mq5    |
//| EMA(9/21) crossover with RSI(14) confirmation; indicator only.   |
//+------------------------------------------------------------------+
#property copyright "Educational example"
#property version   "1.00"
#property indicator_chart_window
#property indicator_buffers 2
#property indicator_plots   2
#property indicator_label1  "BUY setup"
#property indicator_type1   DRAW_ARROW
#property indicator_color1  clrLimeGreen
#property indicator_width1  2
#property indicator_label2  "SELL setup"
#property indicator_type2   DRAW_ARROW
#property indicator_color2  clrTomato
#property indicator_width2  2

input int FastEMAPeriod = 9;
input int SlowEMAPeriod = 21;
input int RSIPeriod = 14;
input double BuyRSIMin = 50.0;
input double BuyRSIMax = 70.0;
input double SellRSIMin = 30.0;
input double SellRSIMax = 50.0;
input bool EnablePopupAlerts = true;

 double BuyBuffer[];
 double SellBuffer[];
 int FastHandle = INVALID_HANDLE;
 int SlowHandle = INVALID_HANDLE;
 int RSIHandle = INVALID_HANDLE;
 datetime LastAlertBar = 0;

int OnInit()
{
   if(FastEMAPeriod < 1 || SlowEMAPeriod < 2 || RSIPeriod < 2 || FastEMAPeriod >= SlowEMAPeriod)
      return INIT_PARAMETERS_INCORRECT;

   SetIndexBuffer(0, BuyBuffer, INDICATOR_DATA);
   SetIndexBuffer(1, SellBuffer, INDICATOR_DATA);
   ArraySetAsSeries(BuyBuffer, true);
   ArraySetAsSeries(SellBuffer, true);
   PlotIndexSetInteger(0, PLOT_ARROW, 233);
   PlotIndexSetInteger(1, PLOT_ARROW, 234);
   PlotIndexSetDouble(0, PLOT_EMPTY_VALUE, EMPTY_VALUE);
   PlotIndexSetDouble(1, PLOT_EMPTY_VALUE, EMPTY_VALUE);
   PlotIndexSetInteger(0, PLOT_SHIFT, 0);
   PlotIndexSetInteger(1, PLOT_SHIFT, 0);
   IndicatorSetString(INDICATOR_SHORTNAME, "XAUUSD EMA/RSI Signal (closed bar)");

   FastHandle = iMA(_Symbol, _Period, FastEMAPeriod, 0, MODE_EMA, PRICE_CLOSE);
   SlowHandle = iMA(_Symbol, _Period, SlowEMAPeriod, 0, MODE_EMA, PRICE_CLOSE);
   RSIHandle = iRSI(_Symbol, _Period, RSIPeriod, PRICE_CLOSE);
   if(FastHandle == INVALID_HANDLE || SlowHandle == INVALID_HANDLE || RSIHandle == INVALID_HANDLE)
      return INIT_FAILED;
   return INIT_SUCCEEDED;
}

void OnDeinit(const int reason)
{
   if(FastHandle != INVALID_HANDLE) IndicatorRelease(FastHandle);
   if(SlowHandle != INVALID_HANDLE) IndicatorRelease(SlowHandle);
   if(RSIHandle != INVALID_HANDLE) IndicatorRelease(RSIHandle);
}

int OnCalculate(const int rates_total,
                const int prev_calculated,
                const datetime &time[],
                const double &open[],
                const double &high[],
                const double &low[],
                const double &close[],
                const long &tick_volume[],
                const long &volume[],
                const int &spread[])
{
   if(rates_total < SlowEMAPeriod + RSIPeriod + 2)
      return 0;
   if(BarsCalculated(FastHandle) < rates_total || BarsCalculated(SlowHandle) < rates_total || BarsCalculated(RSIHandle) < rates_total)
      return prev_calculated;

   double fast[], slow[], rsi[];
   ArraySetAsSeries(fast, true);
   ArraySetAsSeries(slow, true);
   ArraySetAsSeries(rsi, true);
   if(CopyBuffer(FastHandle, 0, 0, rates_total, fast) <= 0 ||
      CopyBuffer(SlowHandle, 0, 0, rates_total, slow) <= 0 ||
      CopyBuffer(RSIHandle, 0, 0, rates_total, rsi) <= 0)
      return prev_calculated;

   ArraySetAsSeries(time, true);
   ArraySetAsSeries(low, true);
   ArraySetAsSeries(high, true);
   int start = (prev_calculated == 0) ? rates_total - 2 : MathMin(rates_total - 2, rates_total - prev_calculated + 1);
   for(int i = start; i >= 1; --i)
   {
      BuyBuffer[i] = EMPTY_VALUE;
      SellBuffer[i] = EMPTY_VALUE;
      bool crossUp = fast[i] > slow[i] && fast[i + 1] <= slow[i + 1];
      bool crossDown = fast[i] < slow[i] && fast[i + 1] >= slow[i + 1];
      double offset = MathMax((high[i] - low[i]) * 0.25, 10 * _Point);
      if(crossUp && rsi[i] >= BuyRSIMin && rsi[i] <= BuyRSIMax)
      {
         BuyBuffer[i] = low[i] - offset;
         if(i == 1 && EnablePopupAlerts && time[i] != LastAlertBar)
         {
            Alert(_Symbol, " ", EnumToString(_Period), ": BUY setup confirmed on closed candle. Verify risk before acting.");
            LastAlertBar = time[i];
         }
      }
      else if(crossDown && rsi[i] >= SellRSIMin && rsi[i] <= SellRSIMax)
      {
         SellBuffer[i] = high[i] + offset;
         if(i == 1 && EnablePopupAlerts && time[i] != LastAlertBar)
         {
            Alert(_Symbol, " ", EnumToString(_Period), ": SELL setup confirmed on closed candle. Verify risk before acting.");
            LastAlertBar = time[i];
         }
      }
   }
   BuyBuffer[0] = EMPTY_VALUE;
   SellBuffer[0] = EMPTY_VALUE;
   return rates_total;
}
//+------------------------------------------------------------------+
