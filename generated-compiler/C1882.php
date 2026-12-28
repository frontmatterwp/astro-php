<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1882 {
public static function f1882($l0, $l1) {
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
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
C1854::f1854($l0, $l4);
break 6;
} while (false);
C1851::f1851($l0, ($l4 + 8) & 0xFFFFFFFF);
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 5; }
C1853::f1853($l0, ($l4 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
C1845::f1845($l0, ($l4 + 28) & 0xFFFFFFFF);
do {
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 1; }
C1846::f1846($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l5 === 0);
if ($t11) { break 1; }
C1878::f1878($l0, $l5);
} while (false);
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C1877::f1877($l0, unpack('V', $__astroCompiler_M, $t12)[1]);
do {
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
C1853::f1853($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ($l4 === (unpack('V', $__astroCompiler_M, $t16)[1]));
if ($t17) { break 4; }
$t18 = $l0; $t19 = ($l4 + 4294967292) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 4;
} while (false);
C1845::f1845($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t20 = $l4 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l5 === 0);
if ($t21) { break 1; }
C1846::f1846($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1877::f1877($l0, unpack('V', $__astroCompiler_M, $t22)[1]);
do {
$t23 = $l4 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l4 === 0);
if ($t24) { break 1; }
C1853::f1853($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ($l4 === (unpack('V', $__astroCompiler_M, $t26)[1]));
if ($t27) { break 3; }
$t28 = $l0; $t29 = ($l4 + 4294967292) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 3;
} while (false);
C2028::f2028($l0, $l4);
break 2;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
