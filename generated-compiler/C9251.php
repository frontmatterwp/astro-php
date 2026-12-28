<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9251 {
public static function f9251($l0, $l1) {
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = ((($l3 > 29)) ? (($l3 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 10; } elseif ($t1 === 2) { break 10; } elseif ($t1 === 3) { break 10; } elseif ($t1 === 4) { break 10; } elseif ($t1 === 5) { break 10; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } elseif ($t1 === 11) { break 4; } elseif ($t1 === 12) { break 9; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 4; } elseif ($t1 === 15) { break 4; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 7; } elseif ($t1 === 18) { break 4; } elseif ($t1 === 19) { break 5; } elseif ($t1 === 20) { break 2; } elseif ($t1 === 21) { break 6; } elseif ($t1 === 22) { break 10; } elseif ($t1 === 23) { break 9; } elseif ($t1 === 24) { break 9; } elseif ($t1 === 25) { break 10; } elseif ($t1 === 26) { break 2; } elseif ($t1 === 27) { break 10; } else { break 1; }
} while (false);
C11769::f11769(1205508, 173, 1205596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 8; $t4 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 8;
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 7;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 4; $t10 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 6;
} while (false);
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 8; $t13 = ((unpack('V', $__astroCompiler_M, $t11)[1]) + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C10092::f10092(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t14)[1]);
C10093::f10093($l1, ($l2 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 4; $t17 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) !== 4294967295);
if ($t19) { break 2; }
break 4;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l1 + 4; $t22 = ((unpack('V', $__astroCompiler_M, $t20)[1]) + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 20);
$t24 = $l0 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l3 === 0);
if ($t25) { break 2; }
$t26 = $l4 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
$l0 = (($l5 > $l0)) ? $l5 : $l0;
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10092::f10092(($l2 + 4) & 0xFFFFFFFF, $l0);
C10093::f10093($l1, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
C10092::f10092(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t27)[1]);
C10093::f10093($l1, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t28)[1]), 20);
$t29 = $l0 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$l0 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l3 === 0);
if ($t30) { break 2; }
$t31 = $l4 + 12; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$l0 = (($l5 > $l0)) ? $l5 : $l0;
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C10092::f10092(($l2 + 4) & 0xFFFFFFFF, $l0);
C10093::f10093($l1, ($l2 + 4) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
