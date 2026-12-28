<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11000 {
public static function f11000($l0, $l1) {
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
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = ((__s32($l0) > __s32(5))) ? (($l0 + 4294967290) & 0xFFFFFFFF) : 7;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l5 !== (((__s32($l1) > __s32(5))) ? (($l1 + 4294967290) & 0xFFFFFFFF) : 7));
if ($t4) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t5 = $l5;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } elseif ($t5 === 5) { break 6; } elseif ($t5 === 6) { break 7; } elseif ($t5 === 7) { break 8; } else { break 1; }
} while (false);
$t6 = C11093::f11093(($l4 + 4) & 0xFFFFFFFF, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t6;
break 8;
} while (false);
$t7 = $l4 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = (int)(((unpack('g', $__astroCompiler_M, $t7)[1]) == (unpack('g', $__astroCompiler_M, $t8)[1])));
break 7;
} while (false);
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = (int)(((unpack('V', $__astroCompiler_M, $t9)[1]) === (unpack('V', $__astroCompiler_M, $t10)[1])));
break 6;
} while (false);
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l3 = (int)(((ord($__astroCompiler_M[$t11])) === (ord($__astroCompiler_M[$t12]))));
break 5;
} while (false);
$t13 = C11135::f11135(($l4 + 4) & 0xFFFFFFFF, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t13;
break 4;
} while (false);
$t14 = $l4 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = ((int)(((unpack('g', $__astroCompiler_M, $t14)[1]) == (unpack('g', $__astroCompiler_M, $t15)[1])))) & ((int)(((unpack('g', $__astroCompiler_M, $t16)[1]) == (unpack('g', $__astroCompiler_M, $t17)[1]))));
break 3;
} while (false);
$t18 = C7497::f7497(($l4 + 4) & 0xFFFFFFFF, ($l0 + 4) & 0xFFFFFFFF);
$l3 = $t18;
break 2;
} while (false);
$t19 = $l2 + 8; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 12; $t22 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = C11133::f11133(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t23;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
