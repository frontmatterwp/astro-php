<?php
namespace AstroPHP\Internal\Generated;
final class C459 {
public static function f459($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l1 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
$l1 = $l1;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 1; }
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) !== 4);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (unpack('V', $__astroPHP_M, $t9)[1]); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== 1701869940);
if ($t11) { break 1; }
do {
$t12 = $l0 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 0);
if ($t13) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t14 = $l0 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l0 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$l1 = 1;
do {
do {
do {
do {
do {
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l0 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l0 + 4294967290) & 0xFFFFFFFF;
if ($t17 === 0) { break 4; } elseif ($t17 === 1) { break 5; } elseif ($t17 === 2) { break 5; } elseif ($t17 === 3) { break 5; } elseif ($t17 === 4) { break 5; } elseif ($t17 === 5) { break 5; } elseif ($t17 === 6) { break 5; } elseif ($t17 === 7) { break 5; } elseif ($t17 === 8) { break 5; } elseif ($t17 === 9) { break 1; } elseif ($t17 === 10) { break 5; } elseif ($t17 === 11) { break 5; } elseif ($t17 === 12) { break 5; } elseif ($t17 === 13) { break 5; } elseif ($t17 === 14) { break 5; } elseif ($t17 === 15) { break 5; } elseif ($t17 === 16) { break 2; } elseif ($t17 === 17) { break 5; } elseif ($t17 === 18) { break 3; } else { break 5; }
} while (false);
$l1 = 0;
$t18 = $l2; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l0 = ($l2 + 7) & 0xFFFFFFFF;
$t19 = $l0; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = ((((unpack('P', $__astroPHP_M, $t18)[1]) ^ 8530215921266484596) | ((unpack('P', $__astroPHP_M, $t19)[1]) ^ 8390322045806928246)) === 0);
if ($t20) { break 4; }
$t21 = $l2; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$s0 = (int)(((((unpack('P', $__astroPHP_M, $t21)[1]) ^ 7882255027320415604) | ((unpack('P', $__astroPHP_M, $t22)[1]) ^ 8390322045806928237)) !== 0));
return $s0;
} while (false);
do {
$t23 = C1937::f1937($l2, 1082284, $l0);
$t24 = $t23;
if ($t24) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t25 = C1937::f1937($l2, 1082306, $l0);
$t26 = $t25;
if ($t26) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = 1;
$t27 = ($l0 + 4294967290) & 0xFFFFFFFF;
if ($t27 === 0) { break 2; } elseif ($t27 === 1) { break 3; } elseif ($t27 === 2) { break 3; } elseif ($t27 === 3) { break 3; } elseif ($t27 === 4) { break 3; } elseif ($t27 === 5) { break 3; } elseif ($t27 === 6) { break 3; } elseif ($t27 === 7) { break 3; } elseif ($t27 === 8) { break 3; } elseif ($t27 === 9) { break 3; } elseif ($t27 === 10) { break 3; } elseif ($t27 === 11) { break 3; } elseif ($t27 === 12) { break 3; } elseif ($t27 === 13) { break 3; } elseif ($t27 === 14) { break 3; } elseif ($t27 === 15) { break 3; } elseif ($t27 === 16) { break 3; } elseif ($t27 === 17) { break 3; } elseif ($t27 === 18) { break 1; } else { break 3; }
} while (false);
$l1 = 0;
$t28 = C1937::f1937($l2, 1082328, $l0);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
$l1 = 1;
$t30 = ($l0 !== 6);
if ($t30) { break 2; }
} while (false);
$t31 = C1937::f1937($l2, 1080914, $l0);
$l1 = (int)(($t31 !== 0));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l0 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l0;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t32 = $l0;
if ($t32) { continue 1; }
break;
}
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
