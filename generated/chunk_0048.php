<?php
namespace AstroValidation;
function f1609($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 & 33554432;
if ($t2) { break 1; }
do {
$t3 = $l2 & 67108864;
if ($t3) { break 1; }
$t4 = f2983($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f3016($l0, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = f2993($l0, $l1);
return $t6;
}

function f1610($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
f1544(($l2 + 4) & 0xFFFFFFFF, $l0, 10);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2973($l1, (int)(($l3 !== 0)), 1, 0, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$l0 = $t3;
f1546(($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1611($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
$t0 = ((($l3 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
f1476($l4, $l1, $l2, 43);
do {
$t1 = $l4; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = $l4 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = f1474($l5, $l6, 43);
$l7 = $t4;
$l1 = ($l7) ? $l1 : $l5;
$l2 = ($l7) ? $l2 : $l6;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
do {
$t6 = f1474($l1, $l2, 95);
$t7 = $t6;
if ($t7) { break 1; }
f1531(($l4 + 8) & 0xFFFFFFFF, $l2);
while (true) {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$t9 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$l6 = ord($__hbM[$t9]);
$l5 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l5 & 255) < 10);
if ($t10) { break 5; }
$t11 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t11) { break 4; }
$t12 = (((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t12) { break 2; }
$t13 = (($l6 & 255) !== 95);
if ($t13) { break 6; }
break 8;
} while (false);
do {
$t14 = ((__popcnt($l3)) === 1);
if ($t14) { break 1; }
$t15 = $l4 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l4 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
f1548(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t15)[1], unpack('V', $__hbM, $t16)[1], $l3);
break 13;
} while (false);
$t17 = $l4 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l4 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
f1533(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
$l2 = __clz32($l3);
$t19 = ($l2 === 31);
if ($t19) { break 2; }
$t20 = $l4 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = $l4 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$l5 = unpack('V', $__hbM, $t21)[1];
do {
$l2 = $l2 ^ 31;
$t22 = __remu(32, $l2);
if ($t22) { break 1; }
f1547(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 13;
} while (false);
f1549(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 12;
} while (false);
$l5 = ($l6 + 4294967241) & 0xFFFFFFFF;
break 3;
} while (false);
f2996(1099972);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l6 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t23 = (($l5 & 255) < ($l3 & 255));
if ($t23) { break 2; }
} while (false);
$t24 = $l0; $t25 = 4294967294; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = 1; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
f1546(($l4 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
f133(($l4 + 8) & 0xFFFFFFFF, $l5);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l0; $t29 = 4294967294; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = 1; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
break 4;
} while (false);
f2957(1095268, 63, 1099956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0; $t33 = 4294967294; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = 0; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
break 2;
} while (false);
$t36 = $l4 + 28; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l0 + 8; $t38 = unpack('V', $__hbM, $t36)[1]; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 20; if ($t39 + 8 > $__hbN) __oob($t39);
$t40 = $l0; $t41 = unpack('P', $__hbM, $t39)[1]; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
f1546(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1612($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l2 = 0;
do {
while (true) {
$t2 = ($l1 < 2);
if ($t2) { break 2; }
$l4 = $l1 >> (1 & 31);
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t3 = (($l0 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l3 < (unpack('V', $__hbM, $t3)[1]))) ? $l2 : $l5;
$l1 = ($l1 - $l4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
return ($l2 + ((int)(($l3 >= (unpack('V', $__hbM, $t4)[1]))))) & 0xFFFFFFFF;
}

function f1613($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f1614($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
f1615($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t4 = $l1 + 56; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 255);
if ($t5) { break 1; }
f1617($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t6 = $l1 + 64; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l2 === 0);
if ($t7) { break 1; }
f1618($l0, $l2);
} while (false);
f1619($l0, ($l1 + 68) & 0xFFFFFFFF);
$t8 = $l1 + 84; if ($t8 + 4 > $__hbN) __oob($t8);
f1620($l0, unpack('V', $__hbM, $t8)[1]);
}

function f1614($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = __mul32((unpack('V', $__hbM, $t0)[1]), 20);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1646($l0, $l1);
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1615($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1616($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 60);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1737($l0, $l3);
$l2 = ($l2 + 4294967236) & 0xFFFFFFFF;
$l3 = ($l3 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1617($l0, $l1) {
global $__hbM, $__hbN;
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
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 13; } elseif ($t1 === 12) { break 14; } elseif ($t1 === 13) { break 15; } elseif ($t1 === 14) { break 16; } elseif ($t1 === 15) { break 17; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 19; } elseif ($t1 === 18) { break 20; } elseif ($t1 === 19) { break 21; } elseif ($t1 === 20) { break 22; } elseif ($t1 === 21) { break 23; } elseif ($t1 === 22) { break 24; } elseif ($t1 === 23) { break 25; } elseif ($t1 === 24) { break 26; } elseif ($t1 === 25) { break 27; } elseif ($t1 === 26) { break 28; } elseif ($t1 === 27) { break 29; } elseif ($t1 === 28) { break 30; } elseif ($t1 === 29) { break 31; } elseif ($t1 === 30) { break 32; } elseif ($t1 === 31) { break 33; } elseif ($t1 === 32) { break 34; } elseif ($t1 === 33) { break 35; } elseif ($t1 === 34) { break 36; } elseif ($t1 === 35) { break 37; } elseif ($t1 === 36) { break 38; } elseif ($t1 === 37) { break 39; } elseif ($t1 === 38) { break 40; } elseif ($t1 === 39) { break 41; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 42; } elseif ($t1 === 49) { break 42; } elseif ($t1 === 50) { break 42; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1615($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1615($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f1615($l0, unpack('V', $__hbM, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
f1615($l0, unpack('V', $__hbM, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1615($l0, unpack('V', $__hbM, $t6)[1]);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f1615($l0, unpack('V', $__hbM, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1662($l0, unpack('V', $__hbM, $t8)[1]);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
f1615($l0, unpack('V', $__hbM, $t9)[1]);
return;
} while (false);
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1663($l0, unpack('V', $__hbM, $t10)[1]);
return;
} while (false);
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
f1615($l0, unpack('V', $__hbM, $t11)[1]);
return;
} while (false);
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
f1664($l0, unpack('V', $__hbM, $t12)[1]);
return;
} while (false);
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
f1665($l0, unpack('V', $__hbM, $t13)[1]);
return;
} while (false);
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
f1666($l0, unpack('V', $__hbM, $t14)[1]);
return;
} while (false);
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
f1646($l0, unpack('V', $__hbM, $t15)[1]);
return;
} while (false);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
f1667($l0, unpack('V', $__hbM, $t16)[1]);
return;
} while (false);
$t17 = $l1 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
f1668($l0, unpack('V', $__hbM, $t17)[1]);
return;
} while (false);
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
f1669($l0, unpack('V', $__hbM, $t18)[1]);
return;
} while (false);
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
f1670($l0, unpack('V', $__hbM, $t19)[1]);
return;
} while (false);
$t20 = $l1 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
f1671($l0, unpack('V', $__hbM, $t20)[1]);
return;
} while (false);
$t21 = $l1 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
f1672($l0, unpack('V', $__hbM, $t21)[1], $l1);
return;
} while (false);
$t22 = $l1 + 4; if ($t22 + 4 > $__hbN) __oob($t22);
f1673($l0, unpack('V', $__hbM, $t22)[1]);
return;
} while (false);
$t23 = $l1 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
f1667($l0, unpack('V', $__hbM, $t23)[1]);
return;
} while (false);
$t24 = $l1 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
f1668($l0, unpack('V', $__hbM, $t24)[1]);
return;
} while (false);
$t25 = $l1 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
f1674($l0, unpack('V', $__hbM, $t25)[1]);
return;
} while (false);
$t26 = $l1 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
f1646($l0, unpack('V', $__hbM, $t26)[1]);
return;
} while (false);
$t27 = $l1 + 4; if ($t27 + 4 > $__hbN) __oob($t27);
f1675($l0, unpack('V', $__hbM, $t27)[1]);
return;
} while (false);
$t28 = $l1 + 4; if ($t28 + 4 > $__hbN) __oob($t28);
f1676($l0, unpack('V', $__hbM, $t28)[1]);
return;
} while (false);
$t29 = $l1 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
f1615($l0, unpack('V', $__hbM, $t29)[1]);
return;
} while (false);
$t30 = $l1 + 4; if ($t30 + 4 > $__hbN) __oob($t30);
f1646($l0, unpack('V', $__hbM, $t30)[1]);
return;
} while (false);
$t31 = $l1 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
f1677($l0, unpack('V', $__hbM, $t31)[1]);
return;
} while (false);
$t32 = $l1 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
f1656($l0, unpack('V', $__hbM, $t32)[1]);
return;
} while (false);
$t33 = $l1 + 4; if ($t33 + 4 > $__hbN) __oob($t33);
f1678($l0, unpack('V', $__hbM, $t33)[1]);
return;
} while (false);
$t34 = $l1 + 4; if ($t34 + 4 > $__hbN) __oob($t34);
f1643($l0, unpack('V', $__hbM, $t34)[1]);
return;
} while (false);
$t35 = $l1 + 4; if ($t35 + 4 > $__hbN) __oob($t35);
f1644($l0, unpack('V', $__hbM, $t35)[1]);
return;
} while (false);
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
f1679($l0, unpack('V', $__hbM, $t36)[1]);
return;
} while (false);
$t37 = $l1 + 4; if ($t37 + 4 > $__hbN) __oob($t37);
f1679($l0, unpack('V', $__hbM, $t37)[1]);
return;
} while (false);
$t38 = $l1 + 4; if ($t38 + 4 > $__hbN) __oob($t38);
f1680($l0, unpack('V', $__hbM, $t38)[1]);
return;
} while (false);
$t39 = $l1 + 4; if ($t39 + 4 > $__hbN) __oob($t39);
f1646($l0, unpack('V', $__hbM, $t39)[1]);
return;
} while (false);
$t40 = $l1 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
f1681($l0, unpack('V', $__hbM, $t40)[1]);
return;
} while (false);
$t41 = $l1 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
f1682($l0, unpack('V', $__hbM, $t41)[1]);
return;
} while (false);
f1683($l0, $l1);
}

function f1618($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1740($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1619($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = __mul32((unpack('V', $__hbM, $t0)[1]), 24);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1636($l0, $l1);
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1620($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
do {
do {
do {
do {
do {
$t12 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ord($__hbM[$t12]);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 3; } elseif ($t13 === 3) { break 4; } elseif ($t13 === 4) { break 5; } else { break 1; }
} while (false);
f1649($l0, $l4);
break 6;
} while (false);
f1723($l0, $l4);
break 5;
} while (false);
f1724($l0, $l4);
break 4;
} while (false);
f1724($l0, $l4);
break 3;
} while (false);
f1725($l0, $l4);
break 2;
} while (false);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1621($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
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
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 20; } elseif ($t2 === 1) { break 20; } elseif ($t2 === 2) { break 20; } elseif ($t2 === 3) { break 20; } elseif ($t2 === 4) { break 20; } elseif ($t2 === 5) { break 20; } elseif ($t2 === 6) { break 20; } elseif ($t2 === 7) { break 20; } elseif ($t2 === 8) { break 20; } elseif ($t2 === 9) { break 20; } elseif ($t2 === 10) { break 20; } elseif ($t2 === 11) { break 20; } elseif ($t2 === 12) { break 20; } elseif ($t2 === 13) { break 20; } elseif ($t2 === 14) { break 18; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 3; } elseif ($t2 === 17) { break 4; } elseif ($t2 === 18) { break 5; } elseif ($t2 === 19) { break 6; } elseif ($t2 === 20) { break 7; } elseif ($t2 === 21) { break 17; } elseif ($t2 === 22) { break 8; } elseif ($t2 === 23) { break 9; } elseif ($t2 === 24) { break 10; } elseif ($t2 === 25) { break 1; } elseif ($t2 === 26) { break 11; } elseif ($t2 === 27) { break 12; } elseif ($t2 === 28) { break 13; } elseif ($t2 === 29) { break 19; } elseif ($t2 === 30) { break 14; } elseif ($t2 === 31) { break 15; } elseif ($t2 === 32) { break 16; } elseif ($t2 === 33) { break 17; } elseif ($t2 === 34) { break 18; } elseif ($t2 === 35) { break 19; } elseif ($t2 === 36) { break 19; } elseif ($t2 === 37) { break 20; } else { break 20; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1622($l0, $l2);
return;
} while (false);
f1623($l0, $l2);
return;
} while (false);
f1624($l0, $l2);
return;
} while (false);
f1625($l0, $l2);
return;
} while (false);
f1626($l0, $l2);
return;
} while (false);
f1627($l0, $l2);
return;
} while (false);
f1628($l0, $l2);
return;
} while (false);
f1629($l0, $l2);
return;
} while (false);
f1630($l0, $l2);
return;
} while (false);
f1631($l0, $l2);
return;
} while (false);
f1632($l0, $l2);
return;
} while (false);
f1633($l0, $l2);
return;
} while (false);
f1634($l0, $l2);
return;
} while (false);
f1635($l0, $l2);
return;
} while (false);
f1636($l0, $l2);
return;
} while (false);
f1618($l0, $l2);
return;
} while (false);
f1637($l0, $l2);
return;
} while (false);
f1637($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

function f1622($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 16) & 0xFFFFFFFF);
f1621($l0, ($l1 + 24) & 0xFFFFFFFF);
f1621($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1623($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
f1640($l0, unpack('V', $__hbM, $t10)[1]);
$t11 = $l1 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
f1637($l0, unpack('V', $__hbM, $t11)[1]);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1624($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
f1639($l0, $l2);
} while (false);
$t12 = $l1 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
f1640($l0, unpack('V', $__hbM, $t12)[1]);
$t13 = $l1 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
f1637($l0, unpack('V', $__hbM, $t13)[1]);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
}

function f1625($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 40; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1674($l0, $l2);
} while (false);
do {
$t10 = $l1 + 44; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 2);
if ($t11) { break 1; }
f1743($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 52; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
f1618($l0, $l2);
} while (false);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l1; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
}

function f1626($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1627($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1737($l0, unpack('V', $__hbM, $t8)[1]);
do {
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = ($l2 - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l2 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t14 = $l0 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1; $t16 = ((unpack('V', $__hbM, $t14)[1]) + $l2) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
}

function f1628($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1684($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1629($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1621($l0, ($l1 + 36) & 0xFFFFFFFF);
do {
$t8 = $l1 + 44; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1621($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 52; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 255);
if ($t11) { break 1; }
f1621($l0, ($l1 + 52) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1630($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1738($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1631($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$l2 = (($l3 < $l2)) ? $l3 : $l2;
$t10 = $l1 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l5 = unpack('V', $__hbM, $t11)[1];
$l6 = $l5;
do {
while (true) {
$t12 = ($l2 === 0);
if ($t12) { break 2; }
f1615($l0, $l6);
f1621($l0, $l4);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = ($l3 === 0);
if ($t13) { break 1; }
$l2 = ((($l5 + (($l3 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$t14 = ($l2 === 0);
if ($t14) { break 1; }
f1615($l0, $l2);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l4 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l4);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l4; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
return;
} while (false);
f2988(1100068);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1632($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1738($l0, $l3);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1633($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1745($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1634($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l2 = ($l1 + 12) & 0xFFFFFFFF;
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 1);
if ($t9) { break 1; }
f1615($l0, $l2);
break 2;
} while (false);
$t10 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
f1615($l0, unpack('V', $__hbM, $t10)[1]);
} while (false);
do {
$t11 = $l1 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1635($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 3);
if ($t9) { break 1; }
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
f1625($l0, unpack('V', $__hbM, $t10)[1]);
break 2;
} while (false);
f1739($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t11 = $l1 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
f1618($l0, $l2);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1636($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1739($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1618($l0, $l2);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1637($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1621($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1638($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = f2565($l1);
do {
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 36; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
f1616($l0, $l3);
} while (false);
do {
$t5 = $l1 + 40; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
f1639($l0, $l3);
} while (false);
$t7 = $l1 + 44; if ($t7 + 4 > $__hbN) __oob($t7);
f1640($l0, unpack('V', $__hbM, $t7)[1]);
do {
$t8 = $l1 + 48; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
f1637($l0, $l3);
} while (false);
do {
$t10 = $l1 + 52; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
f1641($l0, $l1);
} while (false);
}

function f1639($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1640($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = __mul32((unpack('V', $__hbM, $t0)[1]), 48);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1693($l0, $l3);
$l2 = ($l2 + 4294967248) & 0xFFFFFFFF;
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t3 = $l1 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
f1614($l0, ($l2 + 8) & 0xFFFFFFFF);
f1694($l0, ($l2 + 24) & 0xFFFFFFFF);
$t5 = $l2 + 44; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l2 === 0);
if ($t6) { break 1; }
f1637($l0, $l2);
} while (false);
}

function f1641($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1718($l0, ($l1 + 8) & 0xFFFFFFFF);
f1719($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1642($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 7; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1643($l0, $l2);
return;
} while (false);
f1644($l0, $l2);
return;
} while (false);
f1645($l0, $l2);
return;
} while (false);
f1646($l0, $l2);
return;
} while (false);
f1647($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

function f1643($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1726($l0, unpack('V', $__hbM, $t8)[1]);
f1722($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t9 = $l1 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
f1727($l0, $l2);
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1644($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1722($l0, ($l1 + 20) & 0xFFFFFFFF);
f1615($l0, ($l1 + 36) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

