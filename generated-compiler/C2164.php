<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2164 {
public static function f2164($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C2097::f2097($l0, $l3);
break 6;
} while (false);
C2095::f2095($l0, ($l3 + 8) & 0xFFFFFFFF);
$t6 = $l3 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 5; }
C2157::f2157($l0, ($l3 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
C2089::f2089($l0, ($l3 + 28) & 0xFFFFFFFF);
do {
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l4 === 0);
if ($t9) { break 1; }
C2090::f2090($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l4 === 0);
if ($t11) { break 1; }
C2160::f2160($l0, $l4);
} while (false);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C2159::f2159($l0, unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l3 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l3 === 0);
if ($t14) { break 4; }
C2157::f2157($l0, ($l3 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$l4 = ($l3 + 24) & 0xFFFFFFFF;
C2158::f2158($l0, $l4);
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 12; $t17 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C2089::f2089($l0, $l4);
do {
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = ($l4 === 0);
if ($t19) { break 1; }
C2090::f2090($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C2159::f2159($l0, unpack('V', $__astroCompiler_M, $t20)[1]);
do {
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l3 === 0);
if ($t22) { break 1; }
C2157::f2157($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0 + 12; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 4294967295) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 3;
} while (false);
C2158::f2158($l0, ($l3 + 36) & 0xFFFFFFFF);
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 12; $t28 = ((unpack('V', $__astroCompiler_M, $t26)[1]) + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
C2370::f2370($l0, $l3);
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 12; $t31 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 4294967295) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
