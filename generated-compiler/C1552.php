<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1552 {
public static function f1552($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
C1553::f1553($l0, $l1, $l2);
C1554::f1554($l2, 130, $l1);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 20);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
C1555::f1555($l0, $l4, $l2);
$l3 = ($l3 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l2 + 340; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]); $t7 = 131; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255);
C1556::f1556(($l0 + 852) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
} while (false);
do {
$t8 = $l1 + 92; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 308; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2 + 308; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
do {
$t13 = $l1 + 52; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { break 1; }
$t15 = $l2 + 340; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (unpack('V', $__astroCompiler_M, $t15)[1]); $t17 = 132; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l1 + 52; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1557::f1557($l0, unpack('V', $__astroCompiler_M, $t18)[1], $l2);
} while (false);
do {
$t19 = $l1 + 56; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 255);
if ($t20) { break 1; }
$t21 = $l2 + 340; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]); $t23 = 133; if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255);
C1558::f1558($l0, ($l1 + 56) & 0xFFFFFFFF, $l2);
} while (false);
do {
$t24 = $l1 + 64; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) === 0);
if ($t25) { break 1; }
$t26 = $l2 + 340; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]); $t28 = 134; if ($t27 < 0 || $t27 + 2 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255);
$t29 = $l1 + 64; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C1559::f1559($l0, unpack('V', $__astroCompiler_M, $t29)[1], $l2);
} while (false);
$t30 = $l2 + 340; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = (unpack('V', $__astroCompiler_M, $t30)[1]); $t32 = 135; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255);
$t33 = $l1 + 72; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t33)[1]), 24);
$t34 = $l1 + 68; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = ($l3 === 0);
if ($t35) { break 2; }
C1560::f1560($l0, $l4, $l2);
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = $l2 + 340; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = (unpack('V', $__astroCompiler_M, $t36)[1]); $t38 = 136; if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l1 + 84; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C1561::f1561($l0, unpack('V', $__astroCompiler_M, $t39)[1], $l2);
$t40 = $l2 + 308; $t41 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 340; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 340; $t44 = ((unpack('V', $__astroCompiler_M, $t42)[1]) + 4294967288) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C1562::f1562($l0, $l1, $l2);
return;
} while (false);
C11809::f11809(1095504);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
