<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1831 {
public static function f1831($l0, $l1) {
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
C1831::f1831($l0, ($l1 + 8) & 0xFFFFFFFF);
C1831::f1831($l0, ($l1 + 16) & 0xFFFFFFFF);
C1831::f1831($l0, ($l1 + 24) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 20;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
C1825::f1825($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C1863::f1863($l0, unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF;
continue 19;
} while (false);
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
C1825::f1825($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
C1864::f1864($l0, $l3);
} while (false);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C1863::f1863($l0, unpack('V', $__astroCompiler_M, $t14)[1]);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + 8) & 0xFFFFFFFF;
continue 18;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l1 = unpack('V', $__astroCompiler_M, $t16)[1];
C1831::f1831($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 17;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = (unpack('V', $__astroCompiler_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1865::f1865($l0, unpack('V', $__astroCompiler_M, $t18)[1]);
break 18;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C1827::f1827($l0, ((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C1866::f1866($l0, ((unpack('V', $__astroCompiler_M, $t20)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
C1824::f1824($l0, ($l3 + 8) & 0xFFFFFFFF);
C1831::f1831($l0, ($l3 + 36) & 0xFFFFFFFF);
do {
$t22 = $l3 + 44; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 255);
if ($t23) { break 1; }
C1831::f1831($l0, ($l3 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 52) & 0xFFFFFFFF;
$t24 = $l3 + 52; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 255);
if ($t25) { continue 13; }
break 15;
} while (false);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C1867::f1867($l0, ((unpack('V', $__astroCompiler_M, $t26)[1]) + 32) & 0xFFFFFFFF);
break 14;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
C5931::f5931($l2, ($l1 + 8) & 0xFFFFFFFF);
C1827::f1827($l0, ($l1 + 24) & 0xFFFFFFFF);
break 13;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t28)[1]) + 8) & 0xFFFFFFFF);
$t29 = $l2 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = ((unpack('V', $__astroCompiler_M, $t29)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t30 = $l2 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t31 = ($l1 === 0);
if ($t31) { break 13; }
C1867::f1867($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C1868::f1868($l0, ((unpack('V', $__astroCompiler_M, $t32)[1]) + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = ((unpack('V', $__astroCompiler_M, $t33)[1]) + 8) & 0xFFFFFFFF;
continue 8;
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = (unpack('V', $__astroCompiler_M, $t34)[1]) + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l1 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l1 === 0);
if ($t36) { break 9; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
do {
do {
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l1 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = ((ord($__astroCompiler_M[$t38])) !== 3);
if ($t39) { break 1; }
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
C1869::f1869($l0, unpack('V', $__astroCompiler_M, $t40)[1]);
break 2;
} while (false);
$t41 = C1862::f1862(($l1 + 8) & 0xFFFFFFFF);
C333::f333($t41);
} while (false);
$t42 = $l1 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l1 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l1 === 0);
if ($t43) { break 8; }
C1827::f1827($l0, ($l1 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
$t44 = $l1 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l1 = unpack('V', $__astroCompiler_M, $t44)[1];
C333::f333(($l1 + 8) & 0xFFFFFFFF);
$t45 = $l1 + 16; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l1 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l1 === 0);
if ($t46) { break 7; }
C1827::f1827($l0, ($l1 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C1827::f1827($l0, ((unpack('V', $__astroCompiler_M, $t47)[1]) + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = ((unpack('V', $__astroCompiler_M, $t48)[1]) + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l1 = ((unpack('V', $__astroCompiler_M, $t49)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l1 = ((unpack('V', $__astroCompiler_M, $t50)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C1869::f1869($l0, unpack('V', $__astroCompiler_M, $t51)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
