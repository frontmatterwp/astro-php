<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1853 {
public static function f1853($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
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
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 25; } elseif ($t1 === 1) { break 25; } elseif ($t1 === 2) { break 25; } elseif ($t1 === 3) { break 25; } elseif ($t1 === 4) { break 25; } elseif ($t1 === 5) { break 25; } elseif ($t1 === 6) { break 25; } elseif ($t1 === 7) { break 25; } elseif ($t1 === 8) { break 25; } elseif ($t1 === 9) { break 25; } elseif ($t1 === 10) { break 25; } elseif ($t1 === 11) { break 25; } elseif ($t1 === 12) { break 25; } elseif ($t1 === 13) { break 25; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 5; } elseif ($t1 === 18) { break 24; } elseif ($t1 === 19) { break 6; } elseif ($t1 === 20) { break 7; } elseif ($t1 === 21) { break 8; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 10; } elseif ($t1 === 24) { break 11; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 12; } elseif ($t1 === 27) { break 13; } elseif ($t1 === 28) { break 14; } elseif ($t1 === 29) { break 15; } elseif ($t1 === 30) { break 16; } elseif ($t1 === 31) { break 17; } elseif ($t1 === 32) { break 18; } elseif ($t1 === 33) { break 19; } elseif ($t1 === 34) { break 20; } elseif ($t1 === 35) { break 21; } elseif ($t1 === 36) { break 22; } elseif ($t1 === 37) { break 25; } else { break 25; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 21;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
C1853::f1853($l0, ($l1 + 8) & 0xFFFFFFFF);
C1845::f1845($l0, ($l1 + 44) & 0xFFFFFFFF);
C1853::f1853($l0, ($l1 + 16) & 0xFFFFFFFF);
C1853::f1853($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l3 === (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l0; $t8 = ($l3 + 4294967292) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 20;
} while (false);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
C1845::f1845($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
C1846::f1846($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C1877::f1877($l0, unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l1 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1853::f1853($l0, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l1 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ($l1 === (unpack('V', $__astroCompiler_M, $t15)[1]));
if ($t16) { break 21; }
$t17 = $l0; $t18 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 21;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
C1845::f1845($l0, ($l1 + 28) & 0xFFFFFFFF);
do {
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l3 === 0);
if ($t21) { break 1; }
C1846::f1846($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t22 = $l1 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l3 === 0);
if ($t23) { break 1; }
C1878::f1878($l0, $l3);
} while (false);
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C1877::f1877($l0, unpack('V', $__astroCompiler_M, $t24)[1]);
$t25 = $l1 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C1853::f1853($l0, ((unpack('V', $__astroCompiler_M, $t25)[1]) + 8) & 0xFFFFFFFF);
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ($l1 === (unpack('V', $__astroCompiler_M, $t27)[1]));
if ($t28) { break 20; }
$t29 = $l0; $t30 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 20;
} while (false);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
C1853::f1853($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 17;
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = (unpack('V', $__astroCompiler_M, $t32)[1]) + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C1879::f1879($l0, unpack('V', $__astroCompiler_M, $t33)[1]);
break 18;
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
C1848::f1848($l0, ((unpack('V', $__astroCompiler_M, $t34)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C1880::f1880($l0, ((unpack('V', $__astroCompiler_M, $t35)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l1 = unpack('V', $__astroCompiler_M, $t36)[1];
C1845::f1845($l0, ($l1 + 64) & 0xFFFFFFFF);
C1853::f1853($l0, ($l1 + 36) & 0xFFFFFFFF);
do {
$t37 = $l1 + 44; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) === 255);
if ($t38) { break 1; }
C1853::f1853($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t39 = $l1 + 52; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ((ord($__astroCompiler_M[$t39])) === 255);
if ($t40) { break 1; }
C1853::f1853($l0, ($l1 + 52) & 0xFFFFFFFF);
} while (false);
$t41 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l0 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ($l1 === (unpack('V', $__astroCompiler_M, $t42)[1]));
if ($t43) { break 15; }
$t44 = $l0; $t45 = ($l1 + 4294967292) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 15;
} while (false);
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
C1881::f1881($l0, ((unpack('V', $__astroCompiler_M, $t46)[1]) + 32) & 0xFFFFFFFF);
break 14;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l1 = unpack('V', $__astroCompiler_M, $t47)[1];
C5931::f5931($l2, ($l1 + 8) & 0xFFFFFFFF);
C1848::f1848($l0, ($l1 + 24) & 0xFFFFFFFF);
break 13;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t48)[1]) + 8) & 0xFFFFFFFF);
$t49 = $l2 + 12; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l1 = ((unpack('V', $__astroCompiler_M, $t49)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t50 = $l2 + 8; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l3 = unpack('V', $__astroCompiler_M, $t50)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t51 = ($l1 === 0);
if ($t51) { break 13; }
C1881::f1881($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C1882::f1882($l0, ((unpack('V', $__astroCompiler_M, $t52)[1]) + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l1 = ((unpack('V', $__astroCompiler_M, $t53)[1]) + 8) & 0xFFFFFFFF;
continue 8;
} while (false);
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = (unpack('V', $__astroCompiler_M, $t54)[1]) + 24; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l1 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l1 === 0);
if ($t56) { break 9; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
do {
do {
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l1 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$t59 = ((ord($__astroCompiler_M[$t58])) !== 3);
if ($t59) { break 1; }
$t60 = $l1 + 12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
C1883::f1883($l0, unpack('V', $__astroCompiler_M, $t60)[1]);
break 2;
} while (false);
$t61 = C1862::f1862(($l1 + 8) & 0xFFFFFFFF);
C1849::f1849($l0, $t61);
} while (false);
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l1 === 0);
if ($t63) { break 8; }
C1848::f1848($l0, ($l1 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
$t64 = $l1 + 4; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l1 = unpack('V', $__astroCompiler_M, $t64)[1];
C1849::f1849($l0, ($l1 + 8) & 0xFFFFFFFF);
$t65 = $l1 + 16; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l1 = unpack('V', $__astroCompiler_M, $t65)[1];
$t66 = ($l1 === 0);
if ($t66) { break 7; }
C1848::f1848($l0, ($l1 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C1848::f1848($l0, ((unpack('V', $__astroCompiler_M, $t67)[1]) + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = ((unpack('V', $__astroCompiler_M, $t68)[1]) + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = ((unpack('V', $__astroCompiler_M, $t69)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l1 = ((unpack('V', $__astroCompiler_M, $t70)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t71 = $l1 + 4; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
C1883::f1883($l0, unpack('V', $__astroCompiler_M, $t71)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
