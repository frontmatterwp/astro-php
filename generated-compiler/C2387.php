<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2387 {
public static function f2387($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 1;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ((ord($__astroCompiler_M[$t0])) + 4294967264) & 0xFFFFFFFF;
$t1 = (($l4 & 255) > 8);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C1933::f1933($l1);
$l1 = $t4;
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l0 = unpack('V', $__astroCompiler_M, $t5)[1];
$l3 = 0;
do {
do {
do {
do {
do {
do {
$t6 = $l4;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 2; } elseif ($t6 === 3) { break 7; } elseif ($t6 === 4) { break 7; } elseif ($t6 === 5) { break 3; } elseif ($t6 === 6) { break 5; } elseif ($t6 === 7) { break 7; } elseif ($t6 === 8) { break 6; } else { break 1; }
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 29; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l3 = (ord($__astroCompiler_M[$t8])) ^ 1;
break 6;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]) + 98; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l3 = (ord($__astroCompiler_M[$t10])) ^ 1;
break 5;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = (unpack('V', $__astroCompiler_M, $t11)[1]) + 73; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l3 = (ord($__astroCompiler_M[$t12])) ^ 1;
break 4;
} while (false);
$l3 = 0;
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 67; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 3; }
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t16)[1]) !== 0));
break 3;
} while (false);
$l3 = 0;
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l1 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l1 + 61; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ord($__astroCompiler_M[$t18]);
if ($t19) { break 2; }
$l3 = 1;
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 2; }
$t22 = C2561::f2561(($l1 + 12) & 0xFFFFFFFF);
$t23 = C2567::f2567(($l0 + 224) & 0xFFFFFFFF, $t22);
$l3 = (int)((($t23 & 16384) === 0));
break 2;
} while (false);
do {
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l1 + 48; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 1; }
$l3 = 1;
$t27 = $l5 + 36; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ord($__astroCompiler_M[$t27]);
if ($t28) { break 2; }
$t29 = C2561::f2561(($l1 + 8) & 0xFFFFFFFF);
C5705::f5705($l2, ($l0 + 224) & 0xFFFFFFFF, $t29);
$l3 = 1;
$t30 = C2612::f2612($l2);
$t31 = ($t30 === 0);
if ($t31) { break 2; }
} while (false);
$t32 = $l0 + 308; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l3 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l1 + 24; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 8; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 16; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l2; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
C5669::f5669(($l0 + 224) & 0xFFFFFFFF, $l3, $l2);
$l3 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
