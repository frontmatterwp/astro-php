<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2087 {
public static function f2087($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
C2088::f2088($l0, ($l1 + 8) & 0xFFFFFFFF);
C2089::f2089($l0, ($l1 + 92) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C2090::f2090($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 255);
if ($t3) { break 1; }
C2091::f2091($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l2 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l2 === 0);
if ($t5) { break 1; }
C2092::f2092($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t6)[1]), 24);
$t7 = $l1 + 68; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l3 === 0);
if ($t8) { break 1; }
C2093::f2093($l0, ($l2 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 2; }
C2092::f2092($l0, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = ((unpack('V', $__astroCompiler_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ord($__astroCompiler_M[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 8; $t20 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C2089::f2089($l0, ($l2 + 28) & 0xFFFFFFFF);
C2094::f2094($l0, ($l2 + 8) & 0xFFFFFFFF);
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 8; $t23 = ((unpack('V', $__astroCompiler_M, $t21)[1]) + 4294967295) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 9;
} while (false);
C2088::f2088($l0, ($l2 + 8) & 0xFFFFFFFF);
C2095::f2095($l0, ($l2 + 24) & 0xFFFFFFFF);
$t24 = $l2 + 32; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l2 + 41; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
C2096::f2096($l0, unpack('V', $__astroCompiler_M, $t24)[1], ((__shru64(73184060880715844, ((((ord($__astroCompiler_M[$t25])) << (4 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF));
break 8;
} while (false);
C2088::f2088($l0, ($l2 + 8) & 0xFFFFFFFF);
$t26 = $l2 + 49; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ord($__astroCompiler_M[$t26]);
if ($t27) { break 4; }
break 6;
} while (false);
C2088::f2088($l0, ($l2 + 8) & 0xFFFFFFFF);
$t28 = $l2 + 49; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 0);
if ($t29) { break 4; }
C2095::f2095($l0, ($l2 + 24) & 0xFFFFFFFF);
break 4;
} while (false);
C2097::f2097($l0, $l2);
break 5;
} while (false);
return;
} while (false);
C2095::f2095($l0, ($l2 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$t30 = $l2 + 36; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t30])) === 255);
if ($t31) { break 2; }
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 8; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C2091::f2091($l0, ($l2 + 36) & 0xFFFFFFFF);
$t35 = $l0 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + 4294967295) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 2;
} while (false);
$t38 = $l2 + 36; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) === 255);
if ($t39) { break 1; }
$t40 = $l0 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 8; $t42 = ((unpack('V', $__astroCompiler_M, $t40)[1]) + 1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C2091::f2091($l0, ($l2 + 36) & 0xFFFFFFFF);
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 8; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + 4294967295) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
