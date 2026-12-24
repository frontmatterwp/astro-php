<?php
namespace AstroPHP\Internal\Generated;
final class C34 {
public static function f34($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } else { break 1; }
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 0);
if ($t4) { break 1; }
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l1 + 56; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 5; }
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 76; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 4; }
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ord($__astroPHP_M[$t11]);
$l4 = (int)(($l3 < 40));
$t12 = $l4;
if ($t12) { break 1; }
do {
do {
do {
do {
$t13 = ($l3 + 4294967248) & 0xFFFFFFFF;
if ($t13 === 0) { break 5; } elseif ($t13 === 1) { break 5; } elseif ($t13 === 2) { break 5; } elseif ($t13 === 3) { break 1; } elseif ($t13 === 4) { break 1; } elseif ($t13 === 5) { break 1; } elseif ($t13 === 6) { break 1; } elseif ($t13 === 7) { break 1; } elseif ($t13 === 8) { break 1; } elseif ($t13 === 9) { break 1; } elseif ($t13 === 10) { break 1; } elseif ($t13 === 11) { break 1; } elseif ($t13 === 12) { break 1; } elseif ($t13 === 13) { break 1; } elseif ($t13 === 14) { break 1; } elseif ($t13 === 15) { break 1; } elseif ($t13 === 16) { break 2; } elseif ($t13 === 17) { break 3; } elseif ($t13 === 18) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
C15::f15($l0, unpack('V', $__astroPHP_M, $t14)[1], $l1);
break 6;
} while (false);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
C9::f9($l0, unpack('V', $__astroPHP_M, $t15)[1]);
break 5;
} while (false);
do {
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 36; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l4 === 0);
if ($t18) { break 1; }
C38::f38($l0, $l4);
} while (false);
C50::f50($l0, ($l1 + 40) & 0xFFFFFFFF);
$t19 = $l1 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
C49::f49($l0, unpack('V', $__astroPHP_M, $t19)[1]);
break 4;
} while (false);
do {
do {
$t20 = $l4;
if ($t20) { break 1; }
$t21 = ((($l3 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t21) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
$t22 = ($l1 === 0);
if ($t22) { break 4; }
C10::f10($l0, $l1);
break 3;
} while (false);
do {
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) === 31);
if ($t25) { break 1; }
C35::f35($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t26 = $l1 + 64; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 2; }
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t28)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1902::f1902(1060284);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
